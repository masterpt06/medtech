#include <WiFi101.h>
#include <ArduinoHttpClient.h>
#include <DHT.h>
#include <NTPClient.h>
#include <WiFiUdp.h>  //Pré-instalada com o Arduino IDE
#include <TimeLib.h>

char SSID[] = "labs";
char PASS_WIFI[] = "1nv3nt@r2023_IPLEIRIA";


char URL[] = "iot.dei.estg.ipleiria.pt";
int PORTO = 80;
int buzzer = A4;
WiFiClient clienteWifi;
HttpClient clienteHTTP = HttpClient(clienteWifi, URL, PORTO);
int ldrPin = A0;
int valorLuz = 0;
#define DHTPIN 0           // Pin Digital onde está ligado o sensor
#define DHTTYPE DHT11      // Tipo de sensor DHT
DHT dht(DHTPIN, DHTTYPE);  // Instanciar e declarar a class DHT

WiFiUDP clienteUDP;
char NTP_SERVER[] = "ntp.ipleiria.pt";
//Servidor de NTP do IPLeiria: ntp.ipleiria.pt
//Fora do IPLeiria servidor: 0.pool.ntp.org
//char NTP_SERVER[] = "0.pool.ntp.org";
NTPClient clienteNTP(clienteUDP, NTP_SERVER, 3600);

void setup() {




  Serial.begin(115200);
  while (!Serial)
    ;

  WiFi.begin(SSID, PASS_WIFI);

  Serial.print("A ligar-se ao Wi-Fi");
  while (WiFi.status() != WL_CONNECTED) {
    Serial.print(".");
    delay(500);
  }

  Serial.println();
  Serial.println("Ligado!");
  Serial.print("IP: ");
  Serial.println(WiFi.localIP());
  Serial.print("Máscara da Rede: ");
  Serial.println(WiFi.subnetMask());
  Serial.print("IP Default Gateway: ");
  Serial.println(WiFi.gatewayIP());
  Serial.print("Potência Sinal: ");
  Serial.println(WiFi.RSSI());

  dht.begin();

  pinMode(buzzer, OUTPUT);
  pinMode(ldrPin, INPUT);
}


void post2API(String nome, float valor, String hora) {
  String URLPath = "/ti/ti067/hospital_inteligente/projeto_ti/api/api.php";
  String contentType = "application/x-www-form-urlencoded";

  String body = "nome=" + nome + "&valor=" + valor + "&hora=" + hora;

  clienteHTTP.post(URLPath, contentType, body);

  //Enquanto a comunicação estiver ativa (connected), aguarda dados ficarem disponíveis(available)
  while (clienteHTTP.connected()) {
    if (clienteHTTP.available()) {
      int responseStatusCode = clienteHTTP.responseStatusCode();
      String responseBody = clienteHTTP.responseBody();
      Serial.println("Status Code: " + String(responseStatusCode) + " Resposta: " + responseBody);
    }
  }
}
int get_estado() {

  clienteHTTP.get("/ti/ti067/hospital_inteligente/projeto_ti/api/api.php?nome=led");
  int statusCode = clienteHTTP.responseStatusCode();
  String resposta = clienteHTTP.responseBody();
  if (statusCode == 200) {
    return resposta.toInt();
  } else {
    Serial.print("Erro ao obter estado do led");
    return 0;
  }  // por defeito, desligado
}
void atualiza_estado(int valor) {
  if (valor == 3) {
    digitalWrite(buzzer, HIGH);
  } else {
    digitalWrite(buzzer, LOW);  // Desliga o buzzer
  }
}


void loop() {
  int estado_led = get_estado();
  atualiza_estado(estado_led);
  float temperatura = dht.readTemperature();
  if (isnan(temperatura)) {
      Serial.println("Erro na leitura de temperatura");
      return;
    }
  //float humidade = dht.readHumidity();
  // float fumo=dht.readFumo();
  //float movimento=dht.readMovimento();
  valorLuz = analogRead(ldrPin);                        // Lê valor entre 0 (muito claro) e 1023 (muito escuro)
  int percentagemLuz = map(valorLuz, 0, 1023, 100, 0);  // Inverter escala
  Serial.print("Percentagem de luz: ");
  Serial.print(percentagemLuz);
  Serial.println("%");
  Serial.print("Temperatura:");
  Serial.println(temperatura);
  //Serial.print("Humidade:");
  // Serial.println(humidade);
  String enviaNome = "temperatura";
  float enviaValor = temperatura;
  char datahora[25];
  update_time(datahora);
  String enviaHora = datahora;
  String nome = "luminosidade";
  float valor = percentagemLuz;



  Serial.print("Data Atual: ");
  Serial.println(datahora);

  post2API(enviaNome, enviaValor, datahora);
  post2API(nome, valor, datahora);
  Serial.println("Enviando pedido GET...");

  clienteHTTP.get("/ti/ti067/hospital_inteligente/projeto_ti/api/api.php?nome=fumo");

  int statusCode = clienteHTTP.responseStatusCode();
  Serial.print("Código de status: ");
  Serial.println(statusCode);

  if (statusCode == 200) {
    String resposta = clienteHTTP.responseBody();
    resposta.trim();  // Remove espaços em branco e quebras de linha
    Serial.print("Valor recebido: ");
    Serial.println(resposta);
    if (resposta == "1") {
      unsigned char i, j;

      //output an frequency
      for (i = 0; i < 150; i++) {
        digitalWrite(buzzer, HIGH);
        delay(1);  //wait for 1ms
        digitalWrite(buzzer, LOW);
        delay(1);  //wait for 1ms
      }
      //output another frequency
      for (i = 0; i < 200; i++) {
        digitalWrite(buzzer, HIGH);
        delay(2);  //wait for 2ms
        digitalWrite(buzzer, LOW);
        delay(2);  //wait for 2ms
      }
    } else {
      digitalWrite(buzzer, LOW);
    }
    
  } else {
    Serial.println("Erro ao obter dados do sensor.");
  }



  delay(5000);
}
void update_time(char *datahora) {
  clienteNTP.update();
  unsigned long epochTime = clienteNTP.getEpochTime();
  sprintf(datahora, "%02d-%02d-%02d %02d:%02d:%02d", year(epochTime), month(epochTime), day(epochTime), hour(epochTime), minute(epochTime), second(epochTime));
}