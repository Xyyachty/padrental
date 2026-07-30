/*
 * I2C SCANNER FOR ESP32
 * Use this to find your LCD I2C address
 * 
 * WIRING:
 *   LCD SDA → GPIO 21
 *   LCD SCL → GPIO 22
 *   LCD VCC → 5V
 *   LCD GND → GND
 * 
 * USAGE:
 *   1. Upload this code to ESP32
 *   2. Open Serial Monitor (115200 baud)
 *   3. It will show the I2C address of your LCD
 *   4. Common addresses: 0x27 or 0x3F
 */

#include <Wire.h>

void setup() {
  Serial.begin(115200);
  Wire.begin(21, 22); // SDA=21, SCL=22
  
  Serial.println("\n=== I2C Scanner ===");
  Serial.println("Scanning...\n");
}

void loop() {
  byte error, address;
  int devices = 0;

  for (address = 1; address < 127; address++) {
    Wire.beginTransmission(address);
    error = Wire.endTransmission();

    if (error == 0) {
      Serial.print("I2C device found at address 0x");
      if (address < 16) {
        Serial.print("0");
      }
      Serial.print(address, HEX);
      Serial.println(" !");
      devices++;
    }
  }
  
  if (devices == 0) {
    Serial.println("No I2C devices found\n");
  } else {
    Serial.println("\nScan complete!");
    Serial.print("Found ");
    Serial.print(devices);
    Serial.println(" device(s)");
  }
  
  delay(5000); // Scan every 5 seconds
}
