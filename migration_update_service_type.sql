-- Migration pour mettre à jour le champ service_type dans la table appointments
-- À exécuter si la table existe déjà avec l'ancien ENUM

USE precord_db;

-- Modifier le type de service_type de ENUM à VARCHAR
ALTER TABLE appointments 
MODIFY COLUMN service_type VARCHAR(100) NOT NULL;

