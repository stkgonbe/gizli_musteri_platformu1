
CREATE DATABASE gizli_musteri;
USE gizli_musteri;


CREATE TABLE kullanicilar(
kullanici_id INT AUTO_INCREMENT PRIMARY KEY,
ad VARCHAR(50) NOT NULL,
soyad VARCHAR(50) NOT NULL,
email VARCHAR(255) UNIQUE NOT NULL,
sifre VARCHAR(255) NOT NULL,
rol ENUM('admin','firma','musteri') NOT NULL,
kayit_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
select * from kullanicilar;

CREATE TABLE firmalar(
firma_id INT AUTO_INCREMENT PRIMARY KEY,
kullanici_id INT NOT NULL,
firma_ad VARCHAR(50) NOT NULL,
sektor VARCHAR(50) NOT NULL,
firma_adres VARCHAR(100) NOT NULL,
firma_telefon VARCHAR(50) NOT NULL,


FOREIGN KEY(kullanici_id)
REFERENCES kullanicilar(kullanici_id)
ON DELETE CASCADE
ON UPDATE CASCADE


);



CREATE TABLE gorevler(
gorev_id INT AUTO_INCREMENT PRIMARY KEY,
firma_id INT NOT NULL,
kullanici_id INT NOT NULL,
gorev_baslik VARCHAR(100) NOT NULL,
gorev_tarihi DATE NOT NULL,
gorev_ucreti INT NOT NULL,
gorev_durum VARCHAR(50) DEFAULT 'Bekliyor',
FOREIGN KEY(firma_id)
REFERENCES firmalar(firma_id)
ON DELETE CASCADE
ON UPDATE CASCADE,
FOREIGN KEY(kullanici_id)
REFERENCES kullanicilar(kullanici_id)
ON DELETE CASCADE
ON UPDATE CASCADE


);


CREATE TABLE gorev_basvurulari(
basvuru_id INT AUTO_INCREMENT PRIMARY KEY,
gorev_id INT NOT NULL,
kullanici_id INT NOT NULL,
basvuru_tarihi DATE NOT NULL,
FOREIGN KEY(gorev_id)
REFERENCES gorevler(gorev_id)
ON DELETE CASCADE,
FOREIGN KEY(kullanici_id)
REFERENCES kullanicilar(kullanici_id)
ON DELETE CASCADE

);







DELIMITER $$
CREATE PROCEDURE Kullanici_Kayit(
p_ad VARCHAR(50),
p_soyad VARCHAR(50),
p_email VARCHAR(255),
p_sifre VARCHAR(255),
p_rol VARCHAR(20)
)
BEGIN
INSERT INTO kullanicilar(
ad,
soyad,
email,
sifre,
rol
)
VALUES(
p_ad,
p_soyad,
p_email,
p_sifre,
p_rol
);
END $$
DELIMITER ;



DELIMITER $$

CREATE PROCEDURE Kullanici_Giris(
p_email VARCHAR(255),
p_sifre VARCHAR(255)
)
BEGIN
SELECT *
FROM kullanicilar
WHERE email=p_email
AND sifre=p_sifre;
END $$
DELIMITER ;

DELIMITER $$

CREATE PROCEDURE Kullanicilari_Listele()
BEGIN

SELECT *
FROM kullanicilar;

END $$

DELIMITER ;


DELIMITER $$

CREATE PROCEDURE Firma_Ekle(
p_kullanici_id INT,
p_firma_ad VARCHAR(50),
p_sektor VARCHAR(50),
p_adres VARCHAR(100),
p_tel VARCHAR(50))
BEGIN
INSERT INTO firmalar(
kullanici_id,
firma_ad,
sektor,
firma_adres,
firma_telefon)
VALUES(
p_kullanici_id,
p_firma_ad,
p_sektor,
p_adres,
p_tel
);
END $$

DELIMITER ;


DELIMITER $$

CREATE PROCEDURE Firmalari_Listele()
BEGIN

SELECT *
FROM firmalar;

END $$

DELIMITER ;




DELIMITER $$

CREATE PROCEDURE Gorev_Ekle(
p_firma_id INT,
p_kullanici_id INT,
p_baslik VARCHAR(100),
p_tarih DATE,
p_ucret INT)
BEGIN
INSERT INTO gorevler(
firma_id,
kullanici_id,
gorev_baslik,
gorev_tarihi,
gorev_ucreti,
gorev_durum)
VALUES(
p_firma_id,
p_kullanici_id,
p_baslik,
p_tarih,
p_ucret,
'Bekliyor');
END $$

DELIMITER ;



DELIMITER $$

CREATE PROCEDURE Gorevleri_Listele()
BEGIN

SELECT *
FROM gorevler;

END $$

DELIMITER ;

---

## -- AÇIK GÖREVLER

DELIMITER $$

CREATE PROCEDURE Acik_Gorevler()
BEGIN

SELECT *
FROM gorevler
WHERE gorev_durum='Bekliyor';

END $$

DELIMITER ;



DELIMITER $$

CREATE PROCEDURE Goreve_Basvur(
p_gorev_id INT,
p_kullanici_id INT
)
BEGIN

INSERT INTO gorev_basvurulari(
gorev_id,
kullanici_id,
basvuru_tarihi
)
VALUES(
p_gorev_id,
p_kullanici_id,
CURDATE()
);

END $$

DELIMITER ;



DELIMITER $$

CREATE PROCEDURE Admin_Istatistik()
BEGIN

SELECT
(SELECT COUNT(*) FROM kullanicilar) AS ToplamKullanici,
(SELECT COUNT(*) FROM firmalar) AS ToplamFirma,
(SELECT COUNT(*) FROM gorevler) AS ToplamGorev,
(SELECT COUNT(*) FROM raporlar) AS ToplamRapor,
(SELECT COUNT(*) FROM odemeler) AS ToplamOdeme;

END $$

DELIMITER ;
DELIMITER $$

CREATE TRIGGER tg_Gorev_Basvuru_Sonrasi
AFTER INSERT ON gorev_basvurulari
FOR EACH ROW
BEGIN
    -- Başvuru yapılan görevin durumunu 'İşlemde' veya 'Dolu' yapıyoruz
    UPDATE gorevler 
    SET gorev_durum = 'İşlemde' 
    WHERE gorev_id = NEW.gorev_id;
END $$

DELIMITER ;


USE gizli_musteri;

DELIMITER $$

CREATE TRIGGER tg_Basvuru_Oncesi_Kontrol
BEFORE INSERT ON gorev_basvurulari
FOR EACH ROW
BEGIN
    DECLARE v_durum VARCHAR(50);

    -- Başvuru yapılmak istenen görevin mevcut durumunu kontrol ediyoruz
    SELECT gorev_durum INTO v_durum 
    FROM gorevler 
    WHERE gorev_id = NEW.gorev_id;

    -- Eğer görev durumu 'Bekliyor' dışında bir şeyse (yani 'İşlemde' veya 'Tamamlandı' ise)
    IF v_durum != 'Bekliyor' THEN
        -- SIGNAL SQLSTATE ile veritabanı seviyesinde hata fırlatıp kaydı engelliyoruz
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Bu göreve zaten başka bir gizli müşteri başvurmuş veya görev kapatılmış!';
    END IF;
END $$

DELIMITER ;
USE gizli_musteri;

-- Kullanıcı Güncelleme ve Silme
DELIMITER $$
CREATE PROCEDURE Kullanici_Guncelle(p_id INT, p_ad VARCHAR(50), p_soyad VARCHAR(50), p_email VARCHAR(255))
BEGIN
    UPDATE kullanicilar SET ad = p_ad, soyad = p_soyad, email = p_email WHERE kullanici_id = p_id;
END $$

CREATE PROCEDURE Kullanici_Sil(p_id INT)
BEGIN
    DELETE FROM kullanicilar WHERE kullanici_id = p_id;
END $$

-- Firma Güncelleme ve Silme
CREATE PROCEDURE Firma_Guncelle(p_id INT, p_ad VARCHAR(50), p_sektor VARCHAR(50), p_adres VARCHAR(100), p_tel VARCHAR(50))
BEGIN
    UPDATE firmalar SET firma_ad = p_ad, sektor = p_sektor, firma_adres = p_adres, firma_telefon = p_tel WHERE firma_id = p_id;
END $$

CREATE PROCEDURE Firma_Sil(p_id INT)
BEGIN
    DELETE FROM firmalar WHERE firma_id = p_id;
END $$

-- Görev Güncelleme ve Silme
CREATE PROCEDURE Gorev_Guncelle(p_id INT, p_baslik VARCHAR(100), p_tarih DATE, p_ucret INT, p_durum VARCHAR(50))
BEGIN
    UPDATE gorevler SET gorev_baslik = p_baslik, gorev_tarihi = p_tarih, gorev_ucreti = p_ucret, gorev_durum = p_durum WHERE gorev_id = p_id;
END $$

CREATE PROCEDURE Gorev_Sil(p_id INT)
BEGIN
    DELETE FROM gorevler WHERE gorev_id = p_id;
END $$
DELIMITER ;

