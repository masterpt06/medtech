import time
import datetime
import requests
import RPi.GPIO as GPIO
import cv2
from bluepy.btle import Scanner
GPIO.setwarnings(False)
GPIO.setmode(GPIO.BCM)
#led
channel = 2  
GPIO.setup(channel, GPIO.OUT)
#fumo
canal_sensor = 17  # GPIO 17 = pino físico 11
GPIO.setup(canal_sensor, GPIO.IN)
#semaforo
green=4
yellow=27
red=22
GPIO.setup(green, GPIO.OUT)
GPIO.setup(yellow, GPIO.OUT)
GPIO.setup(red, GPIO.OUT)
#URL da webcam
webcam_url = "http://10.20.228.101:4747/video"
#URL do servidor
url_post = "https://iot.dei.estg.ipleiria.pt/ti/ti067/hospital_inteligente/projeto_ti/api/upload.php"
API1 = "https://iot.dei.estg.ipleiria.pt/ti/ti067/hospital_inteligente/projeto_ti/api/api.php"

# Configuração inicial do GPIO
GPIO.setwarnings(False)
GPIO.setmode(GPIO.BCM)

# UUID do meu Beacon
UUID_MEU_BEACON = "2f234454cf6d4a0fadf2f4911ba9ffa6"

print("--- Prima CTRL + C para terminar ---")
def Postapi(nome,valor):  
    agora = datetime.datetime.now()
    payload = {'nome': nome, 'valor': valor, 'hora': agora.strftime("%Y-%m-%d %H:%M:%S")}
    r = requests.post('http://iot.dei.estg.ipleiria.pt/ti/ti067/hospital_inteligente/projeto_ti/api/api.php?', data=payload) # Altere o xxx para o numero do seu grupo de projeto
    print(r.text)

def get_estado():
    try:
        r = requests.get(API1 +"?nome=led")
        if r.status_code == 200:
            return int(r.text.strip())
        else:
            print(f"Erro HTTP: {r.status_code}")
    except:
        print("Erro ao obter estado do led")
    return 0  # por defeito, desligado

def atualiza_led(valor):
    if valor==1:
        GPIO.output(channel,GPIO.HIGH)
    elif valor==2:
        GPIO.output(green,GPIO.HIGH)


    
def parse_ibeacon(data):
        try:
            raw = bytes.fromhex(data)
            if raw[0:2] == b'\x4c\x00' and raw[2] == 0x02 and raw[3] == 0x15:
                uuid = raw[4:20].hex()
                major = int.from_bytes(raw[20:22], 'big')
                minor = int.from_bytes(raw[22:24], 'big')
                tx_power = int.from_bytes(raw[24:25], 'big', signed=True)
                return uuid, major, minor, tx_power
        except Exception:
            pass
        return None

try:
    while True:
        estado_led=get_led_estado()
        atualiza_led(estado_led)
        

        r = requests.get('http://iot.dei.estg.ipleiria.pt/ti/ti067/hospital_inteligente/projeto_ti/api/api.php?nome=temperatura')
        rl = requests.get('http://iot.dei.estg.ipleiria.pt/ti/ti067/hospital_inteligente/projeto_ti/api/api.php?nome=luminosidade')
        if r.status_code==200 or rl.status_code==200:
            print(r.text)
            print(rl.text)
            if float(r.text) > 20:
                print("Vou ligar o led da RPI")
                GPIO.output(channel, GPIO.HIGH)  
                Postapi("led",1)
            else:
                print("Vou desligar o led da RPI")
                GPIO.output(channel, GPIO.LOW) 
                Postapi("led",0)
                #luminosidade
            if float(rl.text)>30.0:
                GPIO.output(green, GPIO.HIGH)
                GPIO.output(yellow, GPIO.LOW)
                GPIO.output(red, GPIO.LOW)
                
            elif 10<float(rl.text)<=30:
                GPIO.output(green, GPIO.LOW)
                GPIO.output(yellow, GPIO.HIGH)
                GPIO.output(red, GPIO.LOW)
            
            else:
                GPIO.output(green, GPIO.LOW)
                GPIO.output(yellow, GPIO.LOW)
                GPIO.output(red, GPIO.HIGH)


        else:
            print(r)
        leitura = GPIO.input(canal_sensor)
        if leitura == 1:
            print(" Chama DETETADA!")
            Postapi("fumo",leitura)
        else:
            print(" Nenhuma chama.")
            Postapi("fumo",leitura)
        
        
        time.sleep(5)


    

    scanner = Scanner()
    print("A procurar iBeacons...")
    devices = scanner.scan(10.0)

    # Processar dispositivos encontrados
    for dev in devices:
        for (adtype, desc, value) in dev.getScanData():
            if desc == "Manufacturer" and value:
                parsed = parse_ibeacon(value)
                if parsed:
                    uuid, major, minor, tx_power = parsed
                    print(f"\n iBeacon encontrado:")
                    print(f"  MAC     : {dev.addr}")
                    print(f"  UUID    : {uuid}")
                    print(f"  Major   : {major}")
                    print(f"  Minor   : {minor}")
                    print(f"  TX Power: {tx_power} dB")
                    print(f"  RSSI    : {dev.rssi} dB")
                    
                    # Verifica se é o meu beacon
                    if uuid == UUID_MEU_BEACON:
                        if dev.rssi > -60:
                            print("Beacon está perto. Vou ligar o LED 3 segundos.")
                            GPIO.output(channel, GPIO.HIGH)
                            time.sleep(3)
                            GPIO.output(channel, GPIO.LOW)

                            while True:
                                print("\n--- Nova captura ---")

                                # Captura a imagem
                                cap = cv2.VideoCapture(webcam_url)
                                ret, frame = cap.read()
                                if ret:
                                    cv2.imwrite('captura.jpg', frame)
                                    print("Imagem capturada com sucesso.")
                                else:
                                    print("Erro ao capturar a imagem.")
                                    cap.release()
                                    time.sleep(10)
                                    continue

                                cap.release()

                                # Envia a imagem
                                try:
                                    with open("captura.jpg", "rb") as imagem:
                                        files = {'imagem': imagem}
                                        resposta = requests.post(url_post, files=files)
                                        if resposta.status_code == 200:
                                            print("Imagem enviada com sucesso.")
                                        else:
                                            print(f"Erro ao enviar imagem. Código HTTP: {resposta.status_code}")
                                except Exception as e:
                                    print(f"Erro na conexão: {e}")

                                # Espera 5 segundos antes da próxima captura
                                time.sleep(5)
                        else:
                            print("Beacon está longe. Não vou ligar o LED.")    
        
            


except KeyboardInterrupt:
    # captura excecao CTRL + C
    print("\n O programa foi interrompido pelo utilizador.")
    #break # sai do ciclo while
except Exception as e:
    # captura todos os erros
    print("Erro inesperado:", e)
finally:
    GPIO.cleanup()
    print("Terminou o programa")






    