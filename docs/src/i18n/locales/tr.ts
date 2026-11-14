import type en from './en';

const tr: typeof en = {
  meta: {
    home: {
      title: 'Laravel için modüler monolit araç seti',
      description:
        'Laravel uygulamalarını bağımsız modüller olarak geliştirin. Her modülü oluşturmak, migrate etmek, seed etmek, test etmek ve yönetmek için 53 Artisan komutu.',
    },
    commands: {
      title: 'Komut başvurusu',
      description: 'Tüm php artisan module:* komutları: sözdizimi, seçenekler, örnekler ve hazır senaryolar.',
    },
    developers: {
      title: 'Geliştirici kılavuzu',
      description: 'laravel-modulith paketinin mimarisi, proje yapısı, stub sistemi, test stratejisi ve geliştirme sırası.',
    },
  },
  nav: {
    home: 'Ana sayfa',
    commands: 'Komutlar',
    developers: 'Geliştiriciler',
    github: 'GitHub',
    openMenu: 'Menüyü aç',
    closeMenu: 'Menüyü kapat',
    language: 'Dil',
    theme: 'Açık ve koyu tema arasında geçiş yap',
    skip: 'İçeriğe geç',
    main: 'Ana gezinme',
    onThisPage: 'Bu sayfada',
  },
  common: {
    copy: 'Kopyala',
    copied: 'Kopyalandı',
    syntax: 'Sözdizimi',
    options: 'Seçenekler',
    option: 'Seçenek',
    result: 'Sonuç',
    group: { management: 'Yönetim', generators: 'Üreticiler', runtime: 'Çalıştırma' },
  },
  footer: {
    tagline: 'Laravel 12 ve 13 için modüler monolit araç seti.',
    docs: 'Dokümantasyon',
    resources: 'Kaynaklar',
    packagist: 'Packagist',
    license: 'GPL-3.0-or-later lisansı ile yayımlanır.',
    rights: 'laravel-modulith',
  },
  landing: {
    hero: {
      badge: 'Laravel 12 ve 13 için 0.1.0 sürümü',
      title: 'Laravel uygulamanızı tek büyük klasör olarak değil, modüller olarak geliştirin',
      subtitle:
        'Her özelliğin kendi controller, model, rota, görünüm, migration ve testleri olsun. 53 Artisan komutu bunları sizin için oluşturur ve çalıştırır.',
      primary: 'Komut başvurusunu oku',
      secondary: 'GitHub’da görüntüle',
      install: 'Composer ile kur',
    },
    stats: { commands: 'Artisan komutu', generators: 'kod üretici', tests: 'test metodu', php: 'asgari PHP' },
    features: {
      title: 'Bir modülün ihtiyacı olan her şey tek komut uzağında',
      subtitle: 'Paket modülleri bulur, başlatır ve yönetir. Siz normal Laravel kodu yazmaya devam edersiniz.',
      items: {
        scaffold: {
          title: 'Tek adımda eksiksiz modül',
          text: 'module:make provider, rotalar, görünümler, yapılandırma, factory, seeder ve bir Feature testi oluşturur; autoload kaydını composer.json’a ekler.',
        },
        nested: {
          title: 'İç içe modüller',
          text: 'TaskManager/Task gibi adlar ek ayar olmadan çalışır. Namespace, alias ve rota öneki otomatik türetilir.',
        },
        generators: {
          title: '39 üretici',
          text: 'Controller, model, job, policy, repository ve daha fazlası doğru modülde, doğru namespace ile oluşturulur.',
        },
        runtime: {
          title: 'Modülü tanıyan çalıştırma',
          text: 'Migration, seed, test ve rota listesini tek bir modül ya da tüm etkin modüller için çalıştırın.',
        },
        toggle: {
          title: 'Etkinleştir veya devre dışı bırak',
          text: 'Bir modülü silmeden kapatın. Devre dışı modüller tüm “bütün modüller” komutlarında atlanır.',
        },
        stubs: {
          title: 'Kendi şablonlarınız',
          text: 'Stub’ları yayımlayıp düzenleyin. Sizin sürümünüz önceliklidir; diğer stub’lar varsayılan kalır.',
        },
      },
    },
    video: {
      title: 'Çalışırken görün',
      subtitle: 'Kısa bir anlatım: paketi kurun, bir modül oluşturun ve testlerini çalıştırın.',
      play: 'Videoyu oynat',
      videoTitle: 'Laravel Modulith tanıtımı',
      note: 'Oynatıcı, oynat düğmesine bastıktan sonra YouTube’dan gizlilik geliştirilmiş modda yüklenir.',
    },
    steps: {
      title: 'Kurulumdan ilk modüle üç komutla',
      subtitle: 'Sail ile ya da Sail olmadan her Laravel 12 veya 13 projesinde çalışır.',
      items: [
        { title: 'Paketi kurun', text: 'Composer ile ekleyin. Service provider otomatik keşfedilir.' },
        { title: 'Modül oluşturun', text: 'Modül iskeletini oluşturun; isterseniz repository ve arayüzüyle birlikte.' },
        { title: 'Migrasyon', text: 'Yalnızca o modülün migrasyonlarını çalıştırın.' },
        { title: 'Test', text: 'Kendi uygulamanızda modülün ve iç içe modüllerin testlerini çalıştırmak için test paketini phpunit.xml dosyasına ekleyin' },
      ],
    },
    compat: {
      title: 'Modern Laravel için tasarlandı',
      subtitle: 'CI matrisinde test edilir ve copyleft lisansla yayımlanır.',
      items: [
        { label: 'Laravel', value: '12.x ve 13.x', note: 'illuminate/support, console ve filesystem' },
        { label: 'PHP', value: '8.2 – 8.4', note: 'Laravel 13’ün kendisi 8.3 veya üstünü gerektirir' },
        { label: 'Testler', value: '176 metot', note: '21 dosyada, PHPUnit 11.5 ve 12 üzerinde' },
        { label: 'Lisans', value: 'GPL-3.0-or-later', note: 'Komutların ürettiği kod projenize aittir' },
      ],
    },
    cta: {
      title: 'Monolitinizi bölmeye hazır mısınız?',
      text: 'Komut başvurusuyla başlayın ya da paketin nasıl yapıldığını okuyun.',
      commands: 'Komut başvurusunu aç',
      developers: 'Geliştirici kılavuzunu aç',
    },
  },
  commands: {
    hero: {
      title: 'Komut başvurusu',
      subtitle: '53 php artisan module:* komutunun tamamı tek yerde. Arayın, filtreleyin, kopyalayın.',
    },
    nav: {
      explorer: 'Tüm komutlar',
      concepts: 'Kavramlar',
      derived: 'Türetilen adlar',
      options: 'Seçenekler',
      recipes: 'Senaryolar',
      troubleshooting: 'Sorun giderme',
      stubs: 'Stub’lar',
    },
    explorer: {
      title: 'Tüm komutlar',
      placeholder: 'Ara, örneğin migrate veya controller',
      all: 'Tümü',
      results: '{n} komut',
      empty: 'Aramanıza uyan komut bulunamadı. Başka bir kelime deneyin ya da “Tümü”nü seçin.',
      clear: 'Aramayı temizle',
      hint: 'Her üretici, var olan dosyanın üzerine yazmak için --force seçeneğini de kabul eder.',
    },
    concepts: {
      title: 'Kavramlar',
      items: [
        {
          title: 'Modül adları',
          text: 'Blog ya da TaskManager/Task kullanın. Her bölüm bir harfle başlamalıdır ve StudlyCase biçimine dönüştürülür.',
        },
        {
          title: 'Ad eşleştirme',
          text: 'Çoğu komut büyük-küçük harfi, - ve _ karakterlerini yok sayar. enable ve disable ise module:list çıktısındaki tam adı ister.',
        },
        {
          title: 'Etkin ve devre dışı',
          text: 'Modül adı verilmezse komut tüm etkin modüllerde çalışır. Ad verilirse, devre dışı olsa bile yalnızca o modülde çalışır.',
        },
        {
          title: 'Çıkış kodları',
          text: '0 başarı ya da yapılacak iş olmaması demektir. 1 hata demektir. İkisine de CI hatlarında güvenebilirsiniz.',
        },
      ],
    },
    derived: {
      title: 'Modül adından neler türetilir',
      text: 'Adı bir kez yazarsınız, gerisi ondan gelir.',
      example: 'Örnek modül',
      rows: {
        namespace: 'Namespace',
        alias: 'Alias (görünüm ve yapılandırma anahtarı)',
        routePrefix: 'Rota öneki',
        routeName: 'Rota adı öneki',
        provider: 'Provider sınıfı',
      },
    },
    options: {
      title: 'Bilmeye değer seçenekler',
      text: 'İki üreticinin, üretilen kodu değiştiren varyantları vardır.',
      controller: {
        title: 'module:make-controller',
        rows: [
          { opt: '(seçeneksiz)', text: 'Boş controller' },
          { opt: '--invokable', text: '__invoke ile tek eylemli controller' },
          { opt: '--api', text: 'index, store, show, update, destroy' },
          { opt: '--resource', text: 'create ve edit dahil tüm metotlar' },
        ],
        note: 'Seçenekleri birlikte verirseniz --invokable, --api’den; --api de --resource’tan önceliklidir.',
      },
      model: {
        title: 'module:make-model',
        rows: [
          { opt: '-m', text: 'Migration' },
          { opt: '-f', text: 'Factory' },
          { opt: '-s', text: 'Seeder' },
          { opt: '-c', text: 'Resource controller' },
          { opt: '-p', text: 'Policy' },
          { opt: '-a', text: 'Yukarıdakilerin hepsi' },
        ],
      },
    },
    recipes: {
      title: 'Hazır senaryolar',
      text: 'Bütün bir iş akışını kopyalayın ve modül adlarını değiştirin.',
      tabs: {
        layered: 'Katmanlı modül',
        entity: 'Entity ekle',
        queue: 'Kuyruk tabloları',
        remove: 'Modülü kaldır',
        ci: 'CI hattı',
      },
      warning:
        'Bir modülü silmek kalıcıdır ve veritabanınıza dokunmaz. Önce module:migrate-reset çalıştırın, ardından işinizi commit edin ya da yedekleyin.',
    },
    trouble: {
      title: 'Sorun giderme',
      items: [
        {
          q: 'Modül oluşturduktan sonra Class "Modules\\X\\…" not found hatası',
          a: 'Autoload eskimiş. composer dump-autoload çalıştırın ve modülün PSR-4 eşlemesinin composer.json’da olduğunu kontrol edin.',
        },
        {
          q: 'Module X was not found hatası',
          a: 'Tam adı module:list ile kontrol edin. enable ve disable tam ad ister; diğer komutlar büyük-küçük harfi, - ve _ karakterlerini yok sayar.',
        },
        {
          q: 'module:migrate migration klasörünün bulunamadığını söylüyor',
          a: 'Modülde database/migrations klasörü yok. module:make-migration çalıştırın ya da klasörü oluşturun.',
        },
        {
          q: 'module:route-list rotalarımı göstermiyor',
          a: 'Rotalarınıza ad verin, örneğin ->name(\'blog.posts.index\'), ve modülün etkin olduğundan emin olun.',
        },
        {
          q: 'module:test iç içe modülleri atlıyor',
          a: 'phpunit.xml dosyanızdaki testsuite’e ./Modules/*/*/tests yolunu ekleyin.',
        },
        {
          q: 'module:delete çalışmayı reddediyor',
          a: 'Modülün içinde iç içe modüller var. Önce onları silin ya da --with-nested ekleyin.',
        },
      ],
    },
    stubs: {
      title: 'Stub’ları özelleştirme',
      text: 'Üretici şablonlarını yayımlayın, sonra projenizde düzenleyin. Aynı adlı dosya, paketteki sürümün önüne geçer.',
      note: 'Yer tutucuları her zaman boşlukla yazın: {{ class }}, {{class}} değil.',
    },
    desc: {
      make: 'Yeni bir modülün iskeletini oluşturur ve autoload kaydını yapar.',
      list: 'Tüm modülleri namespace, durum ve yol ile gösterir.',
      enable: 'Bir modülü etkinleştirir. Ad, module:list ile birebir aynı olmalıdır.',
      disable: 'Bir modülü devre dışı bırakır. Diskte kalır ama artık başlatılmaz.',
      delete: 'Bir modülü ve autoload kayıtlarını kalıcı olarak siler.',
      'make-cast': 'Eloquent öznitelik cast sınıfı',
      'make-channel': 'Broadcasting kanal yetkilendirme sınıfı',
      'make-class': 'Düz PHP sınıfı',
      'make-command': 'Otomatik kaydedilen Artisan komutu',
      'make-component': 'Görünümüyle birlikte Blade bileşen sınıfı',
      'make-controller': 'Düz, API, invokable veya resource varyantlı controller',
      'make-enum': 'String tabanlı enum',
      'make-event': 'Event sınıfı',
      'make-exception': 'Özel exception',
      'make-factory': 'Eloquent model factory',
      'make-interface': 'Arayüz (interface)',
      'make-job': 'Kuyruğa alınan job',
      'make-job-middleware': 'Job middleware',
      'make-listener': 'Event listener',
      'make-mail': 'Blade görünümlü Mailable',
      'make-middleware': 'HTTP middleware',
      'make-model': 'Eloquent model; isteğe bağlı migration, factory, seeder, controller ve policy ile',
      'make-notification': 'Bildirim sınıfı',
      'make-observer': 'Model observer',
      'make-policy': 'Yetkilendirme policy’si',
      'make-provider': 'Ek service provider',
      'make-request': 'Form request',
      'make-resource': 'API resource',
      'make-rule': 'Doğrulama kuralı',
      'make-scope': 'Global scope',
      'make-seeder': 'Veritabanı seeder',
      'make-service': 'Servis sınıfı; isteğe bağlı repository bağlantılı',
      'make-test': 'Feature veya unit test',
      'make-trait': 'Trait',
      'make-repository': 'Repository ve arayüzü, otomatik bağlanır',
      'make-migration': 'Migration; oluşturma veya güncelleme addan algılanır',
      'make-view': 'Blade görünümü',
      'make-config': 'Modül aliası altında birleştirilen ek yapılandırma dosyası',
      'make-cache-table': 'cache ve cache_locks tabloları için migration',
      'make-queue-table': 'jobs tablosu için migration',
      'make-queue-batches-table': 'job_batches tablosu için migration',
      'make-queue-failed-table': 'failed_jobs tablosu için migration',
      'make-notifications-table': 'notifications tablosu için migration',
      'make-session-table': 'sessions tablosu için migration',
      migrate: 'Tek bir modülün ya da tüm etkin modüllerin migration’larını çalıştırır.',
      'migrate-rollback': 'Bir modülün son migration’larını geri alır.',
      'migrate-reset': 'Bir modülün tüm migration’larını geri alır.',
      'migrate-refresh': 'Migration’ları geri alıp yeniden çalıştırır; isteğe bağlı seed ile.',
      'migrate-status': 'Hangi migration’ların çalıştığını gösterir.',
      seed: 'Bir modülün varsayılan ya da seçilen seeder’ını çalıştırır.',
      'route-list': 'Her modüle ait rotaları listeler.',
      test: 'Her modülün tests klasörünü PHPUnit ile çalıştırır.',
      publish: 'Özelleştirmek için config, views veya lang dosyalarını yayımlar.',
    },
  },
  dev: {
    hero: {
      title: 'Geliştirici kılavuzu',
      subtitle: 'laravel-modulith nasıl tasarlandı, test edildi ve inşa edildi; genişletmek için gereken her şey burada.',
    },
    meta: { package: 'Paket', version: 'Sürüm', platform: 'Platform', license: 'Lisans' },
    nav: {
      architecture: 'Mimari',
      flows: 'Ana akışlar',
      structure: 'Yapı',
      decisions: 'Kararlar',
      extending: 'Genişletme',
      testing: 'Test',
      roadmap: 'Geliştirme sırası',
      quality: 'Kalite',
    },
    architecture: {
      title: 'Mimari',
      text: 'Her birinin tek bir kuralı olan beş katman. Komutlar ince kalır; tüm yan etkiler altyapı katmanından geçer.',
      layers: {
        presentation: { name: 'Sunum', rule: 'Girdiyi ayrıştır, çıktıyı yazdır, çıkış kodunu döndür. Keşif mantığı yok.' },
        application: { name: 'Uygulama desteği', rule: 'Yeniden kullanılabilir yardımcılar. Belirli bir komutu bilmezler.' },
        domain: { name: 'Alan (domain)', rule: 'Saf modül mantığı: adlandırma, keşif, durum. Konsol çıktısı yok.' },
        infrastructure: { name: 'Altyapı', rule: 'Tüm yan etkiler buradan geçer.' },
        integration: { name: 'Entegrasyon', rule: 'Her şeyi Laravel container’ına bağlar.' },
      },
    },
    flows: {
      title: 'Ana akışlar',
      text: 'Bir komut çalıştığında adım adım ne olur.',
      tabs: {
        create: 'Modül oluşturma',
        generate: 'Sınıf üretme',
        runtime: 'Modülü tanıyan komut çalıştırma',
        delete: 'Modül silme',
      },
      steps: {
        create: [
          'Adı doğrula ve her bölümü StudlyCase’e dönüştür.',
          'Namespace, alias ve rota adlarını türet. Klasör varsa ve --force yoksa dur.',
          'stubs/module klasörünü kopyala, dosyaları yeniden adlandır ve yer tutucuları değiştir.',
          'Ana projenin composer.json dosyasına üç PSR-4 eşlemesi ekle ve modülleri yeniden tara.',
          'composer dump-autoload komutunu bir kez çalıştır ve çıkış kodunu döndür.',
        ],
        generate: [
          'Modülü esnek eşleştirmeyle bul. Bilinmiyorsa 1 koduyla çık.',
          'Sınıf adını NameParser ile ayrıştır ve etkin varyantı seç, örneğin --api.',
          'Sonek eksikse ekle ve --force olmadan dosyanın üzerine yazma.',
          'Yer tutucu haritasını oluştur ve stub’ı render et.',
          'Dosyayı ve eşlik eden görünümü yaz, ardından yolu yazdır.',
        ],
        runtime: [
          'Hedefi belirle: adı verilen modül ya da tüm etkin modüller.',
          'Modüle özgü girdileri topla: migration klasörleri, seeder’lar veya test klasörleri.',
          'Bu girdilerle Laravel komutuna ya da sürece bir kez devret.',
          'Çıkış kodunu döndür; yapılacak iş yoksa uyarıyla 0 döndür.',
        ],
        delete: [
          'Modülü bul ve iç içe modülleri topla. --with-nested yoksa reddet.',
          '--force verilmediyse onay iste. Reddedilirse 1 koduyla çık.',
          'PSR-4 eşlemelerini composer.json’dan kaldır.',
          'Klasörleri en derinden başlayarak sil, sonra durum kayıtlarını ve boş üst klasörleri temizle.',
          'composer dump-autoload komutunu bir kez çalıştır ve 0 koduyla çık.',
        ],
      },
    },
    structure: {
      title: 'Proje yapısı',
      text: 'Her şey nerede duruyor ve ona ne sıklıkla dokunacaksınız.',
      columns: { path: 'Yol', purpose: 'Amaç', change: 'Değişim sıklığı' },
      freq: { rare: 'Nadiren', sometimes: 'Ara sıra', often: 'Sık sık', always: 'Her değişiklikte' },
      rows: {
        modules: 'Alan modeli. Buradaki değişiklik tüm komutları etkiler.',
        commands: 'Elle yazılan her komut için bir sınıf.',
        generators: 'Üretici tanımlarının kaydı. Üretici eklemek için bir satır ekleyin.',
        support: 'Durumsuz yardımcılar ve süreç seam’leri.',
        skeleton: 'Yeni modülün iskeleti. Yer tutucularda boşluk yoktur.',
        stubs: 'Sınıf şablonları. Yer tutucularda boşluk vardır.',
        tests: 'Mantık için unit testler, komutlar ve provider için feature testler.',
      },
      callout: {
        title: 'İki yer tutucu biçimi',
        text: 'Modül iskeleti boşluksuz {{ModuleName}} kullanır. Üretici stub’ları boşluklu {{ class }} kullanır. Bunlar ayrı sistemlerdir, bu yüzden asla karıştırmayın.',
      },
    },
    decisions: {
      title: 'Temel tasarım kararları',
      items: [
        {
          title: 'Veri odaklı tek üretici sınıfı',
          text: 'Yaklaşık 30 üretici yalnızca stub, klasör, namespace ve seçeneklerde farklıdır. Yeni bir üretici eklemek bir stub dosyası ve kayıtta bir satırdır.',
        },
        {
          title: 'Esnek adlar, kesin durum değişikliği',
          text: 'blog yazmak çalışmalı, ama enable ve disable tam olarak bir modülü hedeflemelidir.',
        },
        {
          title: 'Ana composer.json’da PSR-4',
          text: 'Laravel kök Composer dosyası üzerinden autoload eder; bu yüzden make ve delete onu düzenler ve autoload’ı yeniden üretir.',
        },
        {
          title: 'Dış süreçler seam’lerin arkasında',
          text: 'ComposerRunner ve PhpunitRunner testlerde değiştirilebilir, çünkü gerçek süreçler yavaştır.',
        },
        {
          title: 'Projede stub geçersiz kılma',
          text: 'Ekipler kendi kod stilini ister. stubs/modulith içindeki stub, paket sürümünün önüne geçer.',
        },
        {
          title: 'Kurala dayalı bağlantı',
          text: 'Modül provider’ı Repositories/Contracts ve Console/Commands klasörlerini tarar; elle kayıt gerekmez.',
        },
      ],
    },
    extending: {
      title: 'Paketi genişletme',
      text: 'Dört yaygın değişiklik ve her birinin nelere dokunduğu.',
      tabs: { generator: 'Yeni üretici', command: 'Yeni çalıştırma komutu', skeleton: 'Modül iskeleti', variant: 'Stub varyantı' },
      steps: {
        generator: [
          'stubs/generators/action.stub dosyasını {{ namespace }} ve {{ class }} gibi yer tutucularla oluşturun.',
          'GeneratorRegistry::definitions() içine bir GeneratorDefinition ekleyin.',
          'Adı GeneratorRegistryTest içindeki beklenen listeye ekleyin.',
          'composer test çalıştırın ve komutu COMMANDS.md ile changelog’da belgeleyin.',
        ],
        command: [
          'Komutu oluşturun ve isteğe bağlı module argümanı için InteractsWithModules::targetModules() kullanın.',
          'Her dış süreci küçük, enjekte edilebilir bir sınıfın arkasına koyun ki testler onu taklit edebilsin.',
          'Sınıfı ModulithServiceProvider::boot() içinde kaydedin.',
          'Beş durumu test edin: adı verilen modül, tüm etkin modüller, devre dışı modül, bilinmeyen modül, yapılacak iş yok.',
        ],
        skeleton: [
          'stubs/module içindeki dosyaları düzenleyin ve yer tutucuları boşluksuz tutun.',
          'Yapı değişirse ModuleMakeCommandTest’i güncelleyin.',
          'Gerekli elle güncellemeleri changelog’da belirtin; çünkü mevcut modüller eski provider’larını korur.',
        ],
        variant: [
          'Stub dosyasını oluşturun.',
          'Tanımın variants dizisine bir giriş ekleyin.',
          'Varyant anahtarı olarak yalnızca tanımda bildirilen seçenekler kullanılabilir. Bir varyant dir ve namespace değerlerini de geçersiz kılabilir.',
        ],
      },
    },
    testing: {
      title: 'Test stratejisi',
      text: 'Her davranışın bir testi vardır ve üretilen kod geçerli PHP olmalıdır.',
      stats: { methods: 'test metodu', files: 'test dosyası', matrix: 'push başına CI işi' },
      principles: [
        'Her davranışın testi vardır; her komut için en az bir hata yolu da dahildir.',
        'Her test kendi geçici çalışma alanında koşar. Gerçek proje dosyalarına dokunulmaz.',
        'Composer ve PHPUnit, testlerin sahtesiyle değiştirdiği seam’lerin arkasında çalışır.',
        'Migration testleri gerçek Laravel komutlarını bellek içi SQLite üzerinde çalıştırır.',
        'Üretilen her PHP dosyası token_get_all ile ayrıştırılır. Kalan yer tutucu testi başarısız kılar.',
        'Data provider’lar tek bir test gövdesini tüm üreticilere karşı çalıştırır.',
      ],
      ci: 'CI matrisi: Laravel 12 ile PHP 8.2–8.4, Laravel 13 ile PHP 8.3–8.4.',
    },
    roadmap: {
      title: 'Geliştirme sırası',
      text: 'Paketi bu sırayla inşa edin. Her adım yeşil bir composer test ve tek bir commit ile biter.',
      phases: {
        foundation: 'Temel',
        lifecycle: 'Modül yaşam döngüsü',
        generators: 'Üreticiler',
        runtime: 'Çalıştırma komutları',
        release: 'Son rötuşlar ve yayın',
      },
      callout: {
        title: 'Sıra önemlidir',
        text: '6. adım (iskelet), 8’den (module:make) önce gelir. 7. adım (ComposerRunner), Composer çalıştıran her komuttan önce gelir. 10. adım (resolve), tüm üreticilerden önce gelir.',
      },
    },
    quality: {
      title: 'Kalite kapıları ve yayın',
      done: {
        title: 'Tamamlandı tanımı',
        items: [
          'Kod, stub ve test aynı commit’tedir.',
          'Başarı yolu ve en az iki hata yolu test edilmiştir.',
          'Yeni veya değişen stub’lar render edilir ve php -l kontrolünden geçer.',
          'docs/COMMANDS.md, README.md ve CHANGELOG.md güncellenmiştir.',
          'composer test, CI matrisinde yeşildir.',
        ],
      },
      release: {
        title: 'Yayın kontrol listesi',
        items: [
          'composer validate --strict başarılı olur.',
          'Yeni Laravel 12 ve 13 projelerine kurun; make, migrate, test ve delete çalıştırın.',
          'Changelog girdilerini Unreleased bölümünden yeni sürüme taşıyın.',
          'Sürümü etiketleyin, etiketleri push edin ve depoyu Packagist’e gönderin.',
        ],
      },
      license: {
        title: 'Lisans',
        text: 'GPL-3.0-or-later. Paketi kendi koduyla birlikte dağıtan uygulamalar GPL şartlarına uymalıdır. Komutların ürettiği kod ana projeye aittir. Bu bir hukuki tavsiye değildir.',
      },
    },
  },
};

export default tr;
