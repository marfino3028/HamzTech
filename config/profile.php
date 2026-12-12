<?php

/**
 * Profil founder untuk sisi personal portfolio (recruiter) di beranda.
 * linkedin / cv: isi URL atau path (mis. 'files/CV-Marfino-Hamzah.pdf' di public/) — null = tombol disembunyikan.
 */
return [

    'email'    => 'marfinohamzah455@gmail.com',
    'github'   => 'https://github.com/marfino3028',
    'gitlab'   => 'https://gitlab.com/marfinohamzah455',
    'linkedin' => 'https://www.linkedin.com/in/marfino-hamzah/',
    'upwork'   => 'https://www.upwork.com/freelancers/~013e793885f413bb1b',
    'fastwork' => 'https://fastwork.id/user/marfino3028',
    'cv'       => 'files/CV-Marfino-Hamzah-Senior-Full-Stack-Engineer.pdf',
    'cv_backend' => 'files/CV-Marfino-Hamzah-Senior-Backend-Engineer.pdf',

    // Studi kasus unggulan: slug dari config/portfolios.php + ringkasan masalah, peran, hasil.
    'featured' => [
        'e-kemendag-flutter' => [
            'area' => ['id' => 'Layanan Digital Pemerintah · Aplikasi Mobile', 'en' => 'Government Digital Services · Mobile Application', 'ja' => '行政デジタルサービス · モバイルアプリ', 'ko' => '정부 디지털 서비스 · 모바일 앱', 'zh' => '政府数字服务 · 移动应用'],
            'problem' => ['id' => 'Pegawai Kementerian Perdagangan membutuhkan satu pintu untuk absensi dan mengakses aplikasi internal dari ponsel.', 'en' => 'Ministry of Trade staff needed a single entry point to clock in and reach internal applications from their phones.', 'ja' => '商業省の職員は、スマートフォンから打刻と社内アプリの利用ができる一つの入口を必要としていました。', 'ko' => '무역부 직원에게는 휴대폰으로 출퇴근을 기록하고 내부 앱에 접속할 단일 창구가 필요했습니다.', 'zh' => '贸易部员工需要一个统一入口，用手机打卡并访问内部应用。'],
            'role' => ['id' => 'Mobile & backend developer', 'en' => 'Mobile & backend developer', 'ja' => 'モバイル・バックエンド開発者', 'ko' => '모바일·백엔드 개발자', 'zh' => '移动端与后端开发'],
            'result' => ['id' => 'Super app Flutter di App Store dan Play Store yang menyatukan absensi dan akses aplikasi lain.', 'en' => 'A Flutter super app on the App Store and Play Store that brings attendance and other apps together.', 'ja' => '勤怠と各種アプリをまとめた Flutter 製スーパーアプリを App Store と Play Store で公開。', 'ko' => '근태와 다른 앱을 하나로 묶은 Flutter 슈퍼 앱을 App Store와 Play Store에 출시했습니다.', 'zh' => '在 App Store 与 Play Store 上架的 Flutter 超级应用，整合考勤与其他应用。'],
        ],
        'invesnow-laravel-vue' => [
            'area' => ['id' => 'Fintech · Investasi', 'en' => 'Fintech · Investment', 'ja' => 'フィンテック · 投資', 'ko' => '핀테크 · 투자', 'zh' => '金融科技 · 投资'],
            'problem' => ['id' => 'Investor ritel butuh tempat membeli reksa dana dan saham dari agen berlisensi OJK, lengkap dengan informasi pasar.', 'en' => 'Retail investors needed one place to buy mutual funds and stocks from an OJK-licensed agent, with market information.', 'ja' => '個人投資家には、OJK認可の代理店から投資信託や株式を購入し、市場情報も得られる場所が必要でした。', 'ko' => '개인 투자자에게는 OJK 인가 대리점에서 펀드와 주식을 사고 시장 정보도 볼 수 있는 곳이 필요했습니다.', 'zh' => '散户投资者需要一个能从 OJK 持牌代理购买基金和股票并获取市场信息的平台。'],
            'role' => ['id' => 'Full-stack developer', 'en' => 'Full-stack developer', 'ja' => 'フルスタック開発者', 'ko' => '풀스택 개발자', 'zh' => '全栈开发'],
            'result' => ['id' => 'Platform investasi web dengan katalog produk dari manajer investasi terkemuka dan informasi pasar modal.', 'en' => 'A web investment platform with products from leading investment managers and capital market information.', 'ja' => '大手運用会社の商品と資本市場の情報を備えたWeb投資プラットフォーム。', 'ko' => '주요 운용사의 상품과 자본시장 정보를 갖춘 웹 투자 플랫폼.', 'zh' => '汇集主要基金公司产品与资本市场信息的网页投资平台。'],
        ],
        'sengguh-phalcon' => [
            'area' => ['id' => 'Pemerintah Daerah · Pelaporan', 'en' => 'Local Government · Reporting', 'ja' => '地方自治体 · 報告', 'ko' => '지방정부 · 보고', 'zh' => '地方政府 · 报告'],
            'problem' => ['id' => 'Pemda DIY membutuhkan sistem laporan pertanggungjawaban yang dipakai lintas instansi.', 'en' => 'The Yogyakarta regional government needed an accountability reporting system used across agencies.', 'ja' => 'ジョグジャカルタ特別州政府は、各機関が共通で使う説明責任の報告システムを必要としていました。', 'ko' => '욕야카르타 주정부에는 여러 기관이 함께 쓰는 책무 보고 시스템이 필요했습니다.', 'zh' => '日惹特区政府需要一套各机构共用的问责报告系统。'],
            'role' => ['id' => 'Full-stack developer', 'en' => 'Full-stack developer', 'ja' => 'フルスタック開発者', 'ko' => '풀스택 개발자', 'zh' => '全栈开发'],
            'result' => ['id' => 'Sistem pelaporan berbasis web yang berjalan di lingkungan Pemda DIY.', 'en' => 'A web-based reporting system running across the Yogyakarta regional government.', 'ja' => 'ジョグジャカルタ特別州政府全体で稼働するWeb報告システム。', 'ko' => '욕야카르타 주정부 전반에서 운영되는 웹 기반 보고 시스템.', 'zh' => '在日惹特区政府各部门运行的网页报告系统。'],
        ],
        'wezata-flutter-go' => [
            'area' => ['id' => 'Travel · Mobile & Web', 'en' => 'Travel · Mobile & Web', 'ja' => '旅行 · モバイル・Web', 'ko' => '여행 · 모바일·웹', 'zh' => '旅游 · 移动与网页'],
            'problem' => ['id' => 'Bisnis tiket wisata butuh aplikasi pemesanan, kanal agen, dan aplikasi penukaran tiket di lokasi.', 'en' => 'A travel ticket business needed a booking app, an agent channel, and a ticket redemption app on site.', 'ja' => '観光チケット事業者は、予約アプリ、代理店向け窓口、現地でのチケット引換アプリを必要としていました。', 'ko' => '관광 티켓 사업자에게는 예약 앱, 대리점 채널, 현장 티켓 교환 앱이 필요했습니다.', 'zh' => '旅游票务企业需要预订应用、代理渠道以及现场核销应用。'],
            'role' => ['id' => 'Mobile & backend developer', 'en' => 'Mobile & backend developer', 'ja' => 'モバイル・バックエンド開発者', 'ko' => '모바일·백엔드 개발자', 'zh' => '移动端与后端开发'],
            'result' => ['id' => 'Ekosistem aplikasi Flutter + Go dan web booking (Go + Svelte) yang terbit di App Store dan Play Store.', 'en' => 'A Flutter + Go app ecosystem and a booking website (Go + Svelte) published on the App Store and Play Store.', 'ja' => 'Flutter と Go のアプリ群と予約サイト（Go + Svelte）。アプリは App Store と Play Store で公開。', 'ko' => 'Flutter + Go 앱들과 예약 웹사이트(Go + Svelte). 앱은 App Store와 Play Store에 출시했습니다.', 'zh' => 'Flutter + Go 应用系列与预订网站（Go + Svelte），应用已在 App Store 和 Play Store 上架。'],
        ],
        'dashai-ekpkd-nuxt-nest' => [
            'area' => ['id' => 'AI · Pemerintahan', 'en' => 'AI · Government', 'ja' => 'AI · 行政', 'ko' => 'AI · 정부', 'zh' => 'AI · 政府'],
            'problem' => ['id' => 'Pengguna di Kemendagri dan pemerintah daerah perlu bertanya dan menganalisis data kinerja daerah dengan cepat.', 'en' => 'Users at the Ministry of Home Affairs and regional governments needed to ask about and analyse regional performance data quickly.', 'ja' => '内務省と地方政府の利用者は、地域の業績データをすばやく質問・分析する必要がありました。', 'ko' => '내무부와 지방정부 사용자는 지역 성과 데이터를 빠르게 질문하고 분석해야 했습니다.', 'zh' => '内政部和地方政府用户需要快速查询并分析地区绩效数据。'],
            'role' => ['id' => 'Full-stack & AI integration engineer', 'en' => 'Full-stack & AI integration engineer', 'ja' => 'フルスタック・AI統合エンジニア', 'ko' => '풀스택·AI 통합 엔지니어', 'zh' => '全栈与 AI 集成工程师'],
            'result' => ['id' => 'Asisten AI dengan peran pengguna, admin daerah, dan admin OPD.', 'en' => 'An AI assistant with user, regional admin, and agency admin roles.', 'ja' => '利用者、地域管理者、機関管理者の権限を備えたAIアシスタント。', 'ko' => '사용자, 지역 관리자, 기관 관리자 역할을 갖춘 AI 비서.', 'zh' => '具备用户、地区管理员和机构管理员角色的 AI 助手。'],
        ],
        'sirait-nuxt-nest' => [
            'area' => ['id' => 'Legal Tech · PWA', 'en' => 'Legal Tech · PWA', 'ja' => 'リーガルテック · PWA', 'ko' => '리걸테크 · PWA', 'zh' => '法律科技 · PWA'],
            'problem' => ['id' => 'Kantor hukum ingin klien menyampaikan perkara, mengunggah berkas, konsultasi, dan menandatangani surat kuasa tanpa datang ke kantor.', 'en' => 'A law office wanted clients to submit cases, upload documents, book consultations, and sign powers of attorney without visiting.', 'ja' => '法律事務所は、依頼人が来所せずに案件の提出、書類の送付、相談予約、委任状への署名ができることを望んでいました。', 'ko' => '법률사무소는 의뢰인이 방문 없이 사건을 접수하고 서류를 올리고 상담을 예약하고 위임장에 서명하기를 원했습니다.', 'zh' => '律师事务所希望客户无需到场即可提交案件、上传文件、预约咨询并签署授权书。'],
            'role' => ['id' => 'Full-stack developer', 'en' => 'Full-stack developer', 'ja' => 'フルスタック開発者', 'ko' => '풀스택 개발자', 'zh' => '全栈开发'],
            'result' => ['id' => 'Web app dan PWA dengan tanda tangan digital, notifikasi, dan pemantauan tahapan perkara.', 'en' => 'A web app and PWA with digital signatures, notifications, and case stage tracking.', 'ja' => '電子署名、通知、案件の進行確認を備えたWebアプリとPWA。', 'ko' => '전자서명, 알림, 사건 단계 추적을 갖춘 웹 앱과 PWA.', 'zh' => '具备电子签名、通知和案件进度跟踪的网页应用与 PWA。'],
        ],
    ],

    // Keahlian teknis dikelompokkan per area.
    'expertise' => [
        ['key' => 'backend',  'items' => ['PHP / Laravel', 'CodeIgniter', 'Go (Gin, Fiber)', 'Node.js / NestJS', 'Python / FastAPI', 'REST API']],
        ['key' => 'frontend', 'items' => ['Vue / Nuxt', 'React / Next.js', 'Svelte', 'Quasar', 'TypeScript', 'Tailwind CSS']],
        ['key' => 'mobile',   'items' => ['Flutter', 'Dart', 'Play Store & App Store release', 'PWA']],
        ['key' => 'database', 'items' => ['PostgreSQL', 'MySQL', 'MongoDB', 'Firestore', 'Redis']],
        ['key' => 'devops',   'items' => ['Docker', 'Nginx', 'Git / GitLab CI', 'Linux VPS', 'Figma', 'Jira / Notion']],
    ],

];
