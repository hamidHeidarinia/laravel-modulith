import type en from './en';

const az: typeof en = {
  meta: {
    home: {
      title: 'Laravel üçün modul əsaslı monolit alət dəsti',
      description:
        'Laravel tətbiqlərini müstəqil modullar kimi qurun. Hər modulu yaratmaq, miqrasiya etmək, doldurmaq, test etmək və idarə etmək üçün 53 Artisan əmri.',
    },
    commands: {
      title: 'Əmrlər üzrə məlumat',
      description: 'Bütün php artisan module:* əmrləri: sintaksis, seçimlər, nümunələr və hazır ssenarilər.',
    },
    developers: {
      title: 'Developer bələdçisi',
      description: 'laravel-modulith paketinin arxitekturası, layihə strukturu, stub sistemi, test strategiyası və qurulma ardıcıllığı.',
    },
  },
  nav: {
    home: 'Ana səhifə',
    commands: 'Əmrlər',
    developers: 'Developerlər',
    github: 'GitHub',
    openMenu: 'Menyunu aç',
    closeMenu: 'Menyunu bağla',
    language: 'Dil',
    theme: 'İşıqlı və qaranlıq tema arasında keçid',
    skip: 'Məzmuna keç',
    main: 'Əsas naviqasiya',
    onThisPage: 'Bu səhifədə',
  },
  common: {
    copy: 'Kopyala',
    copied: 'Kopyalandı',
    syntax: 'Sintaksis',
    options: 'Seçimlər',
    option: 'Seçim',
    result: 'Nəticə',
    group: { management: 'İdarəetmə', generators: 'Generatorlar', runtime: 'İcra' },
  },
  footer: {
    tagline: 'Laravel 12 və 13 üçün modul əsaslı monolit alət dəsti.',
    docs: 'Sənədləşmə',
    resources: 'Resurslar',
    packagist: 'Packagist',
    license: 'GPL-3.0-or-later lisenziyası ilə yayımlanır.',
    rights: 'laravel-modulith',
  },
  landing: {
    hero: {
      badge: 'Laravel 12 və 13 üçün 0.1.0 versiyası',
      title: 'Laravel tətbiqini bir böyük qovluq kimi yox, modullar kimi qurun',
      subtitle:
        'Hər funksiyanın öz kontrollerləri, modelləri, marşrutları, görünüşləri, miqrasiyaları və testləri olsun. 53 Artisan əmri onları sizin əvəzinizə yaradır və işə salır.',
      primary: 'Əmrlər bələdçisinə bax',
      secondary: 'GitHub-da bax',
      install: 'Composer ilə quraşdır',
    },
    stats: { commands: 'Artisan əmri', generators: 'kod generatoru', tests: 'test metodu', php: 'minimum PHP' },
    features: {
      title: 'Modulun ehtiyac duyduğu hər şey bir əmr aralığındadır',
      subtitle: 'Paket modulları tapır, işə salır və idarə edir. Siz isə adi Laravel kodu yazmağa davam edirsiniz.',
      items: {
        scaffold: {
          title: 'Tam modul bir addımda',
          text: 'module:make provayder, marşrutlar, görünüşlər, konfiqurasiya, factory, seeder və Feature testi yaradır, autoload-u composer.json-da qeydiyyata alır.',
        },
        nested: {
          title: 'İç-içə modullar',
          text: 'TaskManager/Task kimi adlar əlavə ayar olmadan işləyir. Namespace, alias və marşrut prefiksi avtomatik çıxarılır.',
        },
        generators: {
          title: '39 generator',
          text: 'Kontroller, model, job, policy, repository və s. düzgün modulda, düzgün namespace ilə yaradılır.',
        },
        runtime: {
          title: 'Modulu tanıyan icra',
          text: 'Miqrasiya, seed, test və marşrut siyahısını bir modul və ya bütün aktiv modullar üçün icra edin.',
        },
        toggle: {
          title: 'Aktiv et və ya deaktiv et',
          text: 'Modulu silmədən söndürün. Deaktiv modullar bütün «hamısı üçün» əmrlərdə nəzərə alınmır.',
        },
        stubs: {
          title: 'Öz şablonlarınız',
          text: 'Stub-ları dərc edib dəyişdirin. Sizin versiyanız üstünlük qazanır, qalan stub-lar standart qalır.',
        },
      },
    },
    video: {
      title: 'İş başında görün',
      subtitle: 'Qısa nümayiş: paketi quraşdırın, modul yaradın və testlərini işlədin.',
      play: 'Videonu oynat',
      videoTitle: 'Laravel Modulith təqdimatı',
      note: 'Oynatıcı siz oynat düyməsini basdıqdan sonra YouTube-dan məxfilik rejimində yüklənir.',
    },
    steps: {
      title: 'Quraşdırmadan ilk modula qədər üç əmr',
      subtitle: 'Sail ilə və ya Sail olmadan istənilən Laravel 12 və ya 13 layihəsində işləyir.',
      items: [
        { title: 'Paketi quraşdırın', text: 'Composer ilə əlavə edin. Service provider avtomatik aşkarlanır.' },
        { title: 'Modul yaradın', text: 'Modul skeletini yaradın; istəsəniz repository və onun interfeysi ilə birlikdə.' },
        { title: 'Miqrasiya', text: 'Yalnız həmin modulun miqrasiyalarını işə salın.' },
        { title: 'Test', text: 'Öz tətbiqinizdə modulun və iç-içə modulların testlərini işə salmaq üçün test dəstini phpunit.xml faylına əlavə edin' },
      ],
    },
    compat: {
      title: 'Müasir Laravel üçün hazırlanıb',
      subtitle: 'CI matrisində test olunub və copyleft lisenziya ilə yayımlanır.',
      items: [
        { label: 'Laravel', value: '12.x və 13.x', note: 'illuminate/support, console və filesystem' },
        { label: 'PHP', value: '8.2 – 8.4', note: 'Laravel 13-ün özü 8.3 və ya daha yeni versiya tələb edir' },
        { label: 'Testlər', value: '176 metod', note: '21 faylda, PHPUnit 11.5 və 12 üzərində' },
        { label: 'Lisenziya', value: 'GPL-3.0-or-later', note: 'Əmrlərin yaratdığı kod sizin layihənizə məxsusdur' },
      ],
    },
    cta: {
      title: 'Monolitinizi bölməyə hazırsınız?',
      text: 'Əmrlər bələdçisindən başlayın və ya paketin necə qurulduğunu oxuyun.',
      commands: 'Əmrlər bələdçisini aç',
      developers: 'Developer bələdçisini aç',
    },
  },
  commands: {
    hero: {
      title: 'Əmrlər üzrə məlumat',
      subtitle: 'Bütün 53 php artisan module:* əmri bir yerdə. Axtarın, süzgəcdən keçirin, kopyalayın.',
    },
    nav: {
      explorer: 'Bütün əmrlər',
      concepts: 'Anlayışlar',
      derived: 'Çıxarılan adlar',
      options: 'Seçimlər',
      recipes: 'Ssenarilər',
      troubleshooting: 'Problemlərin həlli',
      stubs: 'Stub-lar',
    },
    explorer: {
      title: 'Bütün əmrlər',
      placeholder: 'Axtarış, məsələn migrate və ya controller',
      all: 'Hamısı',
      results: '{n} əmr',
      empty: 'Axtarışa uyğun əmr tapılmadı. Başqa söz yoxlayın və ya «Hamısı»nı seçin.',
      clear: 'Axtarışı təmizlə',
      hint: 'Hər generator mövcud faylı əvəz etmək üçün --force seçimini də qəbul edir.',
    },
    concepts: {
      title: 'Anlayışlar',
      items: [
        {
          title: 'Modul adları',
          text: 'Blog və ya TaskManager/Task yazın. Hər hissə hərflə başlamalıdır və StudlyCase formasına çevrilir.',
        },
        {
          title: 'Adların uyğunlaşdırılması',
          text: 'Əksər əmrlər böyük-kiçik hərfi, - və _ simvollarını nəzərə almır. enable və disable isə module:list-in göstərdiyi dəqiq adı tələb edir.',
        },
        {
          title: 'Aktiv və deaktiv',
          text: 'Modul adı olmadan əmr bütün aktiv modullarda işləyir. Ad verilərsə, deaktiv olsa belə, yalnız həmin modulda işləyir.',
        },
        {
          title: 'Çıxış kodları',
          text: '0 uğur və ya görüləcək iş olmaması deməkdir. 1 xəta deməkdir. Hər ikisinə CI pipeline-larında arxalanmaq olar.',
        },
      ],
    },
    derived: {
      title: 'Modul adından nələr çıxarılır',
      text: 'Adı bir dəfə yazırsınız, qalanı ondan alınır.',
      example: 'Nümunə modul',
      rows: {
        namespace: 'Namespace',
        alias: 'Alias (görünüş və konfiqurasiya açarı)',
        routePrefix: 'Marşrut prefiksi',
        routeName: 'Marşrut adı prefiksi',
        provider: 'Provider sinfi',
      },
    },
    options: {
      title: 'Bilməli olduğunuz seçimlər',
      text: 'İki generatorun yaradılan kodu dəyişən variantları var.',
      controller: {
        title: 'module:make-controller',
        rows: [
          { opt: '(seçimsiz)', text: 'Boş kontroller' },
          { opt: '--invokable', text: '__invoke ilə tək əməliyyatlı kontroller' },
          { opt: '--api', text: 'index, store, show, update, destroy' },
          { opt: '--resource', text: 'create və edit daxil bütün metodlar' },
        ],
        note: 'Seçimləri birləşdirsəniz, --invokable --api-dən, --api isə --resource-dan üstündür.',
      },
      model: {
        title: 'module:make-model',
        rows: [
          { opt: '-m', text: 'Miqrasiya' },
          { opt: '-f', text: 'Factory' },
          { opt: '-s', text: 'Seeder' },
          { opt: '-c', text: 'Resource kontroller' },
          { opt: '-p', text: 'Policy' },
          { opt: '-a', text: 'Yuxarıdakıların hamısı' },
        ],
      },
    },
    recipes: {
      title: 'Hazır ssenarilər',
      text: 'Tam iş axınını kopyalayın və modul adlarını dəyişin.',
      tabs: {
        layered: 'Qatlı modul',
        entity: 'Entity əlavə et',
        queue: 'Növbə cədvəlləri',
        remove: 'Modulu sil',
        ci: 'CI pipeline',
      },
      warning:
        'Modulun silinməsi geri qaytarılmazdır və verilənlər bazasına toxunmur. Əvvəlcə module:migrate-reset işlədin, işinizi commit edin və ya ehtiyat nüsxə çıxarın.',
    },
    trouble: {
      title: 'Problemlərin həlli',
      items: [
        {
          q: 'Modul yaradıldıqdan sonra Class "Modules\\X\\…" not found xətası',
          a: 'Autoload köhnəlib. composer dump-autoload işlədin və modulun PSR-4 xəritələnməsinin composer.json-da olduğunu yoxlayın.',
        },
        {
          q: 'Module X was not found xətası',
          a: 'Dəqiq adı module:list ilə yoxlayın. enable və disable dəqiq ad tələb edir; digər əmrlər böyük-kiçik hərfi, - və _ simvollarını nəzərə almır.',
        },
        {
          q: 'module:migrate miqrasiya qovluğunun tapılmadığını bildirir',
          a: 'Modulda database/migrations qovluğu yoxdur. module:make-migration işlədin və ya qovluğu yaradın.',
        },
        {
          q: 'module:route-list marşrutlarımı göstərmir',
          a: 'Marşrutlara ad verin, məsələn ->name(\'blog.posts.index\'), və modulun aktiv olduğundan əmin olun.',
        },
        {
          q: 'module:test iç-içə modulları atlayır',
          a: 'phpunit.xml faylındakı testsuite-ə ./Modules/*/*/tests yolunu əlavə edin.',
        },
        {
          q: 'module:delete işləməkdən imtina edir',
          a: 'Modulun daxilində iç-içə modullar var. Əvvəlcə onları silin və ya --with-nested əlavə edin.',
        },
      ],
    },
    stubs: {
      title: 'Stub-ların fərdiləşdirilməsi',
      text: 'Generator şablonlarını dərc edin və layihənizdə dəyişdirin. Eyni adlı fayl paket versiyasından üstündür.',
      note: 'Yer tutucuları həmişə boşluqla yazın: {{ class }}, {{class}} yox.',
    },
    desc: {
      make: 'Yeni modulun skeletini yaradır və autoload-unu qeydiyyata alır.',
      list: 'Bütün modulları namespace, status və yol ilə göstərir.',
      enable: 'Modulu aktiv edir. Ad module:list ilə dəqiq üst-üstə düşməlidir.',
      disable: 'Modulu deaktiv edir. Diskdə qalır, lakin artıq işə salınmır.',
      delete: 'Modulu və onun autoload qeydlərini həmişəlik silir.',
      'make-cast': 'Eloquent atribut cast-ı',
      'make-channel': 'Broadcasting kanalının icazə sinfi',
      'make-class': 'Sadə PHP sinfi',
      'make-command': 'Avtomatik qeydiyyatdan keçən Artisan əmri',
      'make-component': 'Görünüşü ilə birlikdə Blade komponent sinfi',
      'make-controller': 'Sadə, API, invokable və ya resource variantlı kontroller',
      'make-enum': 'String tipli enum',
      'make-event': 'Event sinfi',
      'make-exception': 'Xüsusi exception',
      'make-factory': 'Eloquent model factory-si',
      'make-interface': 'İnterfeys',
      'make-job': 'Növbəyə qoyulan job',
      'make-job-middleware': 'Job middleware',
      'make-listener': 'Event listener',
      'make-mail': 'Blade görünüşü ilə Mailable',
      'make-middleware': 'HTTP middleware',
      'make-model': 'Eloquent model; istəyə görə miqrasiya, factory, seeder, kontroller və policy ilə',
      'make-notification': 'Bildiriş sinfi',
      'make-observer': 'Model observer-i',
      'make-policy': 'İcazə policy-si',
      'make-provider': 'Əlavə service provider',
      'make-request': 'Form request',
      'make-resource': 'API resource',
      'make-rule': 'Validasiya qaydası',
      'make-scope': 'Global scope',
      'make-seeder': 'Verilənlər bazası seeder-i',
      'make-service': 'Servis sinfi; istəyə görə repository ilə əlaqəli',
      'make-test': 'Feature və ya unit testi',
      'make-trait': 'Trait',
      'make-repository': 'Repository və interfeysi, avtomatik bağlanır',
      'make-migration': 'Miqrasiya; yaratma və ya dəyişmə addan müəyyən edilir',
      'make-view': 'Blade görünüşü',
      'make-config': 'Modul aliasının altında birləşdirilən əlavə konfiqurasiya faylı',
      'make-cache-table': 'cache və cache_locks cədvəlləri üçün miqrasiya',
      'make-queue-table': 'jobs cədvəli üçün miqrasiya',
      'make-queue-batches-table': 'job_batches cədvəli üçün miqrasiya',
      'make-queue-failed-table': 'failed_jobs cədvəli üçün miqrasiya',
      'make-notifications-table': 'notifications cədvəli üçün miqrasiya',
      'make-session-table': 'sessions cədvəli üçün miqrasiya',
      migrate: 'Bir modulun və ya bütün aktiv modulların miqrasiyalarını icra edir.',
      'migrate-rollback': 'Modulun son miqrasiyalarını geri qaytarır.',
      'migrate-reset': 'Modulun bütün miqrasiyalarını geri qaytarır.',
      'migrate-refresh': 'Miqrasiyaları geri qaytarıb yenidən icra edir; istəyə görə seed ilə.',
      'migrate-status': 'Hansı miqrasiyaların icra olunduğunu göstərir.',
      seed: 'Modulun standart və ya seçilmiş seeder-ini işlədir.',
      'route-list': 'Hər modula aid marşrutları siyahılayır.',
      test: 'Hər modulun tests qovluğunu PHPUnit ilə işlədir.',
      publish: 'Fərdiləşdirmək üçün config, views və ya lang fayllarını dərc edir.',
    },
  },
  dev: {
    hero: {
      title: 'Developer bələdçisi',
      subtitle: 'laravel-modulith necə layihələndirilib, test edilib və qurulub; onu genişləndirmək üçün lazım olan hər şey.',
    },
    meta: { package: 'Paket', version: 'Versiya', platform: 'Platforma', license: 'Lisenziya' },
    nav: {
      architecture: 'Arxitektura',
      flows: 'Əsas axınlar',
      structure: 'Struktur',
      decisions: 'Qərarlar',
      extending: 'Genişləndirmə',
      testing: 'Test',
      roadmap: 'Qurulma ardıcıllığı',
      quality: 'Keyfiyyət',
    },
    architecture: {
      title: 'Arxitektura',
      text: 'Hər birinin bir qaydası olan beş qat. Əmrlər nazik qalır; bütün kənar təsirlər infrastruktur qatından keçir.',
      layers: {
        presentation: { name: 'Təqdimat', rule: 'Girişi oxu, çıxışı yaz, çıxış kodunu qaytar. Modul aşkarlama məntiqi yoxdur.' },
        application: { name: 'Tətbiq dəstəyi', rule: 'Təkrar istifadə olunan köməkçilər. Konkret əmr haqqında məlumatı yoxdur.' },
        domain: { name: 'Domen', rule: 'Saf modul məntiqi: adlandırma, aşkarlama, vəziyyət. Konsola çıxış yoxdur.' },
        infrastructure: { name: 'İnfrastruktur', rule: 'Bütün kənar təsirlər buradan keçir.' },
        integration: { name: 'İnteqrasiya', rule: 'Hər şeyi Laravel konteynerinə bağlayır.' },
      },
    },
    flows: {
      title: 'Əsas axınlar',
      text: 'Əmr işləyəndə addım-addım nə baş verir.',
      tabs: {
        create: 'Modul yaratmaq',
        generate: 'Sinif yaratmaq',
        runtime: 'Modulu tanıyan əmr icrası',
        delete: 'Modulu silmək',
      },
      steps: {
        create: [
          'Adı yoxla və hər hissəni StudlyCase formasına çevir.',
          'Namespace, alias və marşrut adlarını çıxar. Qovluq varsa və --force yoxdursa dayan.',
          'stubs/module qovluğunu kopyala, faylları adlandır və yer tutucuları əvəz et.',
          'Layihənin composer.json faylına üç PSR-4 xəritələnməsi əlavə et və modulları yenidən skan et.',
          'composer dump-autoload əmrini bir dəfə işlət və çıxış kodunu qaytar.',
        ],
        generate: [
          'Modulu çevik uyğunlaşdırma ilə tap. Məlum deyilsə 1 kodu ilə çıx.',
          'Sinif adını NameParser ilə təhlil et və aktiv variantı seç, məsələn --api.',
          'Şəkilçi yoxdursa əlavə et və --force olmadan faylın üzərinə yazma.',
          'Yer tutucu xəritəsini qur və stub-u render et.',
          'Faylı və onun yanındakı görünüşü yaz, sonra yolu çap et.',
        ],
        runtime: [
          'Hədəfi müəyyən et: adı verilən modul və ya bütün aktiv modullar.',
          'Modula aid girişləri topla: miqrasiya qovluqları, seeder-lər və ya test qovluqları.',
          'Həmin girişlərlə Laravel əmrinə və ya prosesə bir dəfə ötür.',
          'Onun çıxış kodunu qaytar; görüləcək iş yoxdursa xəbərdarlıqla 0 qaytar.',
        ],
        delete: [
          'Modulu tap və iç-içə modulları topla. --with-nested olmadan imtina et.',
          '--force yoxdursa təsdiq istə. Rədd edilərsə 1 kodu ilə çıx.',
          'PSR-4 xəritələnmələrini composer.json-dan sil.',
          'Qovluqları ən dərindən başlayaraq sil, sonra status qeydlərini və boş ana qovluqları təmizlə.',
          'composer dump-autoload əmrini bir dəfə işlət və 0 kodu ilə çıx.',
        ],
      },
    },
    structure: {
      title: 'Layihə strukturu',
      text: 'Hər şey harada yerləşir və ona nə qədər tez-tez toxunacaqsınız.',
      columns: { path: 'Yol', purpose: 'Təyinat', change: 'Dəyişmə tezliyi' },
      freq: { rare: 'Nadir', sometimes: 'Bəzən', often: 'Tez-tez', always: 'Hər dəyişiklikdə' },
      rows: {
        modules: 'Domen modeli. Burada dəyişiklik bütün əmrlərə təsir edir.',
        commands: 'Əllə yazılmış hər əmr üçün bir sinif.',
        generators: 'Generator təriflərinin reyestri. Generator əlavə etmək üçün bir sətir əlavə edin.',
        support: 'Vəziyyətsiz köməkçilər və proses seam-ləri.',
        skeleton: 'Yeni modulun skeleti. Yer tutucularda boşluq yoxdur.',
        stubs: 'Sinif şablonları. Yer tutucularda boşluq var.',
        tests: 'Məntiq üçün unit testlər, əmrlər və provider üçün feature testlər.',
      },
      callout: {
        title: 'İki yer tutucu üslubu',
        text: 'Modul skeleti boşluqsuz {{ModuleName}} istifadə edir. Generator stub-ları boşluqlu {{ class }} istifadə edir. Bunlar ayrı sistemlərdir, ona görə heç vaxt qarışdırmayın.',
      },
    },
    decisions: {
      title: 'Əsas dizayn qərarları',
      items: [
        {
          title: 'Verilənlərlə idarə olunan tək generator sinfi',
          text: 'Təxminən 30 generator yalnız stub, qovluq, namespace və seçimlərə görə fərqlənir. Yenisini əlavə etmək bir stub faylı və reyestrdə bir sətirdir.',
        },
        {
          title: 'Çevik adlar, dəqiq vəziyyət dəyişikliyi',
          text: 'blog yazmaq işləməlidir, amma enable və disable dəqiq bir modulu hədəfə almalıdır.',
        },
        {
          title: 'Layihənin composer.json-unda PSR-4',
          text: 'Laravel kök Composer faylı vasitəsilə autoload edir, ona görə make və delete onu dəyişir və autoload-u yenidən yaradır.',
        },
        {
          title: 'Xarici proseslər seam-in arxasında',
          text: 'ComposerRunner və PhpunitRunner testlərdə dəyişdirilə bilər, çünki real proseslər yavaşdır.',
        },
        {
          title: 'Layihədə stub əvəzləmə',
          text: 'Komandalar öz kod üslubunu istəyir. stubs/modulith içindəki stub paket versiyasından üstündür.',
        },
        {
          title: 'Konvensiyaya əsaslanan bağlantı',
          text: 'Modul provider-i Repositories/Contracts və Console/Commands qovluqlarını skan edir, ona görə əl ilə qeydiyyat tələb olunmur.',
        },
      ],
    },
    extending: {
      title: 'Paketin genişləndirilməsi',
      text: 'Dörd ümumi dəyişiklik və hər birinin nəyə toxunduğu.',
      tabs: { generator: 'Yeni generator', command: 'Yeni icra əmri', skeleton: 'Modul skeleti', variant: 'Stub variantı' },
      steps: {
        generator: [
          'stubs/generators/action.stub faylını {{ namespace }} və {{ class }} kimi yer tutucularla yaradın.',
          'GeneratorRegistry::definitions() metoduna bir GeneratorDefinition əlavə edin.',
          'Adı GeneratorRegistryTest-dəki gözlənilən siyahıya əlavə edin.',
          'composer test işlədin və əmri COMMANDS.md və changelog-da sənədləşdirin.',
        ],
        command: [
          'Əmri yaradın və ixtiyari module arqumenti üçün InteractsWithModules::targetModules() istifadə edin.',
          'Hər xarici prosesi kiçik inyeksiya olunan sinfin arxasına qoyun ki, testlər onu saxtalaşdıra bilsin.',
          'Sinfi ModulithServiceProvider::boot() daxilində qeydiyyata alın.',
          'Beş hal test edin: adı verilən modul, bütün aktiv modullar, deaktiv modul, naməlum modul, görüləcək iş yoxdur.',
        ],
        skeleton: [
          'stubs/module fayllarını dəyişin və yer tutucuları boşluqsuz saxlayın.',
          'Struktur dəyişirsə ModuleMakeCommandTest-i yeniləyin.',
          'Lazım olan əl ilə yeniləmələri changelog-da qeyd edin, çünki mövcud modullar köhnə provider-lərini saxlayır.',
        ],
        variant: [
          'Stub faylını yaradın.',
          'Tərifin variants massivinə bir giriş əlavə edin.',
          'Variant açarı olaraq yalnız tərifdə elan edilmiş seçimlər istifadə oluna bilər. Variant dir və namespace-i də əvəz edə bilər.',
        ],
      },
    },
    testing: {
      title: 'Test strategiyası',
      text: 'Hər davranışın testi var və yaradılan kod etibarlı PHP olmalıdır.',
      stats: { methods: 'test metodu', files: 'test faylı', matrix: 'hər push üçün CI job' },
      principles: [
        'Hər davranışın testi var, o cümlədən hər əmr üçün ən azı bir uğursuzluq yolu.',
        'Hər test öz müvəqqəti iş sahəsində işləyir. Real layihə fayllarına toxunulmur.',
        'Composer və PHPUnit testlərin saxta nümunə ilə əvəz etdiyi seam-lərin arxasında işləyir.',
        'Miqrasiya testləri real Laravel əmrlərini yaddaşdakı SQLite üzərində işlədir.',
        'Yaradılan hər PHP faylı token_get_all ilə təhlil edilir. Qalmış yer tutucu testi uğursuz edir.',
        'Data provider-lər bir test gövdəsini bütün generatorlar üzərində işlədir.',
      ],
      ci: 'CI matrisi: Laravel 12 ilə PHP 8.2–8.4, Laravel 13 ilə PHP 8.3–8.4.',
    },
    roadmap: {
      title: 'Qurulma ardıcıllığı',
      text: 'Paketi bu ardıcıllıqla qurun. Hər addım yaşıl composer test və bir commit ilə bitir.',
      phases: {
        foundation: 'Təməl',
        lifecycle: 'Modulun həyat dövrü',
        generators: 'Generatorlar',
        runtime: 'İcra əmrləri',
        release: 'Cilalama və buraxılış',
      },
      callout: {
        title: 'Ardıcıllıq vacibdir',
        text: '6-cı addım (skelet) 8-dən (module:make) əvvəl gəlir. 7-ci addım (ComposerRunner) Composer işlədən hər əmrdən əvvəl gəlir. 10-cu addım (resolve) bütün generatorlardan əvvəl gəlir.',
      },
    },
    quality: {
      title: 'Keyfiyyət qapıları və buraxılış',
      done: {
        title: '«Hazırdır» tərifi',
        items: [
          'Kod, stub və test eyni commit-dədir.',
          'Uğur yolu və ən azı iki uğursuzluq yolu test olunub.',
          'Yeni və ya dəyişən stub-lar render olunur və php -l yoxlamasından keçir.',
          'docs/COMMANDS.md, README.md və CHANGELOG.md yenilənib.',
          'composer test CI matrisində yaşıldır.',
        ],
      },
      release: {
        title: 'Buraxılış yoxlama siyahısı',
        items: [
          'composer validate --strict uğurla keçir.',
          'Təzə Laravel 12 və 13 layihələrinə quraşdırın və make, migrate, test, delete işlədin.',
          'Changelog qeydlərini Unreleased bölməsindən yeni versiyaya köçürün.',
          'Buraxılışa teq verin, teqləri push edin və repozitoriyanı Packagist-ə göndərin.',
        ],
      },
      license: {
        title: 'Lisenziya',
        text: 'GPL-3.0-or-later. Paketi öz kodu ilə birlikdə yayan tətbiqlər GPL şərtlərinə əməl etməlidir. Əmrlərin yaratdığı kod host layihəyə məxsusdur. Bu hüquqi məsləhət deyil.',
      },
    },
  },
};

export default az;
