\# Otobüs Bileti Satın Alma Platformu



Bu proje, PHP ve SQLite kullanılarak Docker üzerinde çalışan dinamik, veritabanı destekli ve çok kullanıcılı bir otobüs bileti satış platformudur.



\## Özellikler



\- \*\*Kullanıcı Sistemi: Kayıt olma, giriş yapma, çıkış yapma ve oturum yönetimi.

\- \*\*Rol Yönetimi: `user`, `company` ve `admin` olmak üzere üç farklı kullanıcı rolü.

\- \*\*Dinamik Arayüz: Kullanıcının rolüne göre değişen menüler ve butonlar.

\- \*\*Sefer Yönetimi:

&nbsp; - Ziyaretçiler ve kullanıcılar için sefer arama ve listeleme.

&nbsp; - `company` adminleri için kendi firmalarına ait seferleri yönetme (Ekleme/Silme/Düzenleme).

\- \*\*Admin Paneli:

&nbsp; - Otobüs firmalarını yönetme (CRUD).

&nbsp; - Firma adminlerini (`company` rolü) yönetme (CRUD) ve firmalara atama.

\- \*\*Bilet İşlemleri:

&nbsp; - Koltuk seçerek bilet satın alma.

&nbsp; - İndirim kuponu uygulama.

&nbsp; - Bakiye sistemi üzerinden ödeme.

&nbsp; - Bilet iptal etme (seferden 1 saat öncesine kadar) ve bakiye iadesi.

\- \*\*PDF Bilet: Satın alınan biletleri PDF olarak indirme.



\## Kullanılan Teknolojiler



\- \*\*Backend: PHP

\- \*\*Veritabanı: SQLite

\- \*\*Web Sunucusu: Nginx 

\- \*\*Paketleme ve Çalıştırma: Docker \& Docker Compose



\## Projeyi Çalıştırma



Bu projeyi yerel makinenizde çalıştırmak için Docker ve Docker Compose'un yüklü olması gerekmektedir.



1\.  \*\*Projeyi Klonlayın:

&nbsp;   git clone https://github.com/MESLEKDAA/bilet-satin-alma.git

&nbsp;   cd bilet-satin-alma

&nbsp;   



2\.  \*\*Docker Container'larını Başlatın:

&nbsp;   docker-compose up -d --build

&nbsp;  







3\.  \*\*Veritabanı Tablolarını Oluşturun:

&nbsp;  docker-compose exec --user www-data backend php db\_setup.php





4\.  \*\*Test Verilerini Ekleyin:



docker-compose exec --user www-data backend php fake\_seed.php

&nbsp;   



5\.  \*\*Uygulamaya Erişin:

&nbsp;   Tarayıcınızı açın ve `http://localhost:8080` adresine gidin.



\## Test Kullanıcıları



`fake\_seed.php` betiğini çalıştırdıktan sonra aşağıdaki test kullanıcıları ile sisteme giriş yapabilirsiniz:



\- \*\*Admin (Sistem Yöneticisi):

&nbsp; - \*\*E-posta:\*\* `admin@gmail.com`

&nbsp; - \*\*Şifre:\*\* `admin123`



\- \*\*Company Admin (Firma Yetkilisi):\*\*

&nbsp; - \*\*E-posta:\*\* `metrotest@gmail.com`

&nbsp; - \*\*Şifre:\*\* `test123`

