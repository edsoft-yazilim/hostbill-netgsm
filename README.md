# HostBill NetGSM SMS Bildirim Modülü

HostBill için NetGSM SMS bildirim entegrasyonu. Admin ve müşterilere otomatik SMS bildirimleri gönderir, gönderilen SMS'lerin loglarını tutar.

## Özellikler

- **Admin SMS bildirimleri** — sistem olaylarında personele SMS gönderimi
- **Müşteri SMS bildirimleri** — fatura, servis durumu vb. müşteriye SMS
- **OTP API** kullanımı — hızlı ve güvenilir teslimat
- **SMS log paneli** — gönderilen tüm SMS'lerin detaylı kaydı
- **İstatistikler** — admin/müşteri bazlı başarılı/başarısız istatistikler
- **Filtreleme** — tarih, tip, durum ve telefon numarasına göre arama
- **Otomatik Türkçe karakter dönüşümü** — OTP API uyumluluğu
- **Telefon numarası normalizasyonu** — farklı formatları destekler

## Kurulum

1. Bu repo'nun içeriğini HostBill kurulum dizinine kopyalayın:

```bash
cp -r includes/ /path/to/hostbill/includes/
```

2. HostBill admin panelinden **Settings → Modules → Notification Modules** sayfasına gidin
3. **NetGSM SMS Notifications** modülünü aktif edin
4. NetGSM hesap bilgilerinizi girin
5. **Settings → Modules → Other Modules** sayfasından **Gönderilen SMS'ler** modülünü aktif edin

## Dosya Yapısı

```
includes/
├── modules/
│   ├── Notification/
│   │   └── netgsm/
│   │       └── class.netgsm.php                 # Ana SMS bildirim modülü
│   └── Other/
│       └── netgsm_smslogs/
│           ├── class.netgsm_smslogs.php         # SMS log modülü
│           └── admin/
│               ├── class.netgsm_smslogs_controller.php  # Admin controller
│               └── default.tpl                  # Log görüntüleme şablonu
└── extend/
    └── hooks/
        └── before_displayadminheader_98.php     # Admin sidebar hook'u
```

## Konfigürasyon

| Ayar | Açıklama |
|------|----------|
| Username | NetGSM abone numarası (850XXXXXXX) |
| Password | NetGSM API şifresi |
| Originator | SMS gönderici başlığı |
| Appname | OTP uygulama adı (opsiyonel) |
| Client Field | Müşteri telefon numarası alanı |
| Test Phone | Bağlantı testi için telefon numarası |

## Veritabanı

Modül aktif edildiğinde aşağıdaki tablo otomatik oluşturulur:

- `hb_netgsm_sms_logs` — SMS gönderim kayıtları

## Admin Panel

Modül aktif edildikten sonra admin panelinde **Logs** menüsüne **Gönderilen SMS'ler** linki eklenir. Bu sayfadan:

- Tüm gönderilen SMS'leri görüntüleyebilirsiniz
- Tip (admin/müşteri/test) ve duruma göre filtreleyebilirsiniz
- Tarih aralığı ve telefon numarasına göre arama yapabilirsiniz
- Eski logları temizleyebilirsiniz

## Lisans

MIT License — [LICENSE](LICENSE)
