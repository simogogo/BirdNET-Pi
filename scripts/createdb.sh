#!/usr/bin/env bash
source /etc/birdnet/birdnet.conf
sqlite3 $HOME/BirdNET-Pi/scripts/birds.db << EOF
DROP TABLE IF EXISTS detections;
CREATE TABLE IF NOT EXISTS detections (
  Date DATE,
  Time TIME,
  Sci_Name VARCHAR(100) NOT NULL,
  Com_Name VARCHAR(100) NOT NULL,
  Confidence FLOAT,
  Lat FLOAT,
  Lon FLOAT,
  Cutoff FLOAT,
  Week INT,
  Sens FLOAT,
  Overlap FLOAT,
  File_Name VARCHAR(100) NOT NULL,
  Vocalization VARCHAR(20) DEFAULT NULL,
  Voc_Confidence FLOAT DEFAULT NULL);
CREATE INDEX "detections_Com_Name" ON "detections" ("Com_Name");
CREATE INDEX "detections_Sci_Name" ON "detections" ("Sci_Name");
CREATE INDEX "detections_Date_Time" ON "detections" ("Date" DESC, "Time" DESC);
CREATE INDEX "detections_Sciname_Date" ON "detections" ("Sci_Name", "Date");
CREATE INDEX "detections_Sciname_Date_Confidence" ON "detections" ("Sci_Name", "Date", "Confidence");
CREATE INDEX "detections_Vocalization" ON "detections" ("Vocalization");
CREATE INDEX "detections_Date_Vocalization" ON "detections" ("Date", "Vocalization");
CREATE TABLE IF NOT EXISTS weather (
  Date DATE,
  Hour INT,
  Temp FLOAT,
  ConditionCode INT,
  IsDay INT,
  WindSpeed FLOAT,
  WindDirection INT,
  PRIMARY KEY (Date, Hour)
);
EOF

chown $USER:$USER $HOME/BirdNET-Pi/scripts/birds.db
chmod g+w $HOME/BirdNET-Pi/scripts/birds.db
