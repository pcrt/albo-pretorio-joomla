# Changelog

Tutte le modifiche rilevanti a questo progetto sono annotate qui.

Il formato si ispira a [Keep a Changelog](https://keepachangelog.com/it/1.1.0/) e il progetto adotta il
[Versionamento Semantico](https://semver.org/lang/it/).

## [1.3.0] — 2026-12-27

Release di manutenzione: prepara il componente a Joomla 7 e corregge il requisito minimo
di Joomla. Le funzioni dell'albo non cambiano: le pagine del sito e dell'amministrazione
danno lo stesso risultato della 1.2.3, verificato pagina per pagina su Joomla 5.4.10 e 6.2.0.

### Requisiti
- **Joomla 5.4 o 6** (prima era dichiarato 5.1). Il plugin dei contenuti viene costruito
  nel modo introdotto da Joomla 5.3: dalla lettura del codice di Joomla 5.1 e 5.2 risulta
  che su quelle versioni la 1.2.x non poteva caricarlo (errore di tipo nel costruttore);
  non è stato riprodotto su un sito. Joomla 5.4 è l'unica versione 5 ancora aggiornata ed
  è quella su cui il componente è provato.
- L'installazione ora **controlla la versione di Joomla** e si ferma con un messaggio se è
  troppo vecchia. Prima il minimo era solo dichiarato: l'installazione partiva comunque.

### Modificato — chiamate che Joomla 7 toglie
- Query: `getQuery(true)` → `createQuery()` (71 punti).
- Viste: `$this->get('Items')` e simili → metodi del modello (19 punti).
- `$app->input` → `getInput()` (9), `getDbo()` → `getDatabase()` (20), `$this->document` →
  `getDocument()` (4), `setQuery($query, 0, n)` → `setLimit()` (2).
- Barra degli strumenti presa dal documento invece di `Toolbar::getInstance()`; tabella
  degli asset creata direttamente invece di `Table::getInstance()`; lingua presa
  dall'applicazione invece di `Factory::getLanguage()`; `$user->id` invece di `$user->get('id')`.
- `AlboonlineHelper::getActions()` restituisce un oggetto `Permessi` invece di un `CMSObject`.
  Si legge allo stesso modo (`->get('core.create')`), quindi gli override non cambiano.
  Non è un `Registry`, che la nota di deprecazione di Joomla indica come sostituto: con i
  nomi delle azioni, che contengono punti, `Registry` perde `core.edit.state` e
  `core.edit.own` (provato su Joomla 5.4 e 6.2).
- Script di installazione del componente e dei due plugin nella forma
  `InstallerScriptInterface`. La forma con la classe dal nome convenzionale è deprecata e
  Joomla 7 non la esegue: l'albo si installerebbe senza plugin e senza lavori pianificati.
- Plugin: il costruttore riceve solo la configurazione, come nei plugin del core da
  Joomla 5.3; il plugin dei contenuti legge l'evento di cancellazione con i suoi metodi.

### Corretto
- PHP 8.4 e 8.5: due parametri con valore predefinito `null` dichiarati senza `?`
  producevano un avviso «Deprecated», visibile a schermo dove la segnalazione degli errori
  è al massimo (`AlboonlineComponent::getTableNameForSection()`, `ProtocolloHelper::generate()`).

### Lasciato com'è, di proposito
- Gestione degli errori con `setError()`/`getError()` (68 punti). È deprecata, ma i
  controller di Joomla 6.2 leggono ancora così l'errore del modello: si cambia insieme al core.
- Preavviso di Joomla sui valori vuoti dello stato (`State::get`): annuncia un cambio di
  comportamento della 7.0 e non dipende da una chiamata deprecata del componente.

### Progetto
- `scripts/`: stesse sostituzioni negli script di sviluppo; corretto un messaggio di
  `seed-categorie.php` che stampava un avviso al posto del tipo di atto.
- `publiccode.yml`: tolte le chiavi che lo standard 0.8.0 depreca (`dependsOn/open` e
  l'ambito `government`); i requisiti sono nella descrizione.

## [1.2.3] — 2026-11-10

Release di manutenzione per la Joomla Extensions Directory (JED), che il 10/11/2026 ha
respinto la 1.2.2 per l'avviso di licenza GPL mancante nelle intestazioni dei file PHP.
Nessun cambiamento funzionale.

### Pacchetto
- Avviso di licenza in ogni file PHP: i file del componente lo avevano già; 495 file
  delle dipendenze (mPDF, psr/log, psr/http-message, myclabs/deep-copy, mpdf/psr-*, file
  generati da Composer) dichiaravano la licenza solo nel composer.json e nel LICENSE del
  pacchetto. Il build (`bin/avviso-licenze-vendor.php`) aggiunge in testa a quei file un
  commento con la licenza dichiarata dal pacchetto (GPL-2.0-only per mPDF, MIT per gli
  altri; LGPL per i due file di mPDF che la dichiarano solo come sigla) e il percorso del
  suo file di licenza. Il codice delle librerie non cambia. Verificato con la regola GPL
  di JED Checker 2.4.4: nessun file senza avviso.

## [1.2.2] — 2026-11-07

Release di manutenzione per la pubblicazione nella Joomla Extensions Directory (JED):
corregge quanto segnalato da JED Checker 2.4.4 e porta il pacchetto sotto i 7 MB accettati
dalla vetrina. Nessun cambiamento funzionale per l'uso normale.

### Corretto
- Elenco atti (vista `Atti`): il meta `robots` non veniva impostato, quindi l'elenco
  ignorava sia l'opzione della voce di menu sia la Configurazione globale del sito
  (es. un sito dimostrativo in `noindex` restava indicizzabile sull'albo). Ora usa
  la voce di menu e, in mancanza, la configurazione globale. La pagina del singolo
  atto non cambia: ha già la sua regola (`noindex` per archiviati e predefinito).
- `script.php`: le versioni minime controllate all'installazione erano PHP 8.1.0 e
  Joomla 5.0.0, mentre i requisiti dichiarati (README, manifest, update server) sono
  PHP 8.3 e Joomla 5.1: ora coincidono. Emerso installando la 1.2.1 su Joomla 6.2 /
  PHP 8.4 il 7/11/2026 (installazione e pagine pubbliche senza errori).
- Manifest (segnalazioni di JED Checker): `<license>` con la dicitura GPL nei tre manifest;
  tolto `<php_minimum>` dai manifest di installazione (resta nell'update server, dove
  appartiene); voci di sottomenu con il solo attributo `view` o `link`, senza `alt`;
  `<authorUrl>` nei due plugin. Tolti dal manifest del componente `<plugins>` e `<config>`,
  che lo schema di Joomla non prevede per un componente: l'elenco dei plugin da installare
  sta ora in `script.php` (che li installa, aggiorna e disinstalla come prima) e il valore
  iniziale `save_history=1` lo semina `script.php` alla prima installazione, solo se manca.
- Lingue: `JGLOBAL_ITEM_NOT_FOUND` (chiave inesistente nel core di Joomla) sostituita da
  `COM_ALBOONLINE_ERROR_ITEM_NOT_FOUND`; `AlboonlineHtml::toggle()` usa
  `COM_ALBOONLINE_TOGGLE` invece della stringa grezza «Toggle». Entrambe definite in it-IT
  e en-GB.
- `FirmaVerifier`: commentata byte per byte la codifica DER dell'OID
  id-aa-signatureTimeStampToken, che lo scanner anti-malware di JED Checker segnala come
  «valore esadecimale»: nessuna modifica alla logica.

### Pacchetto
- Font: si spedisce la sola famiglia DejaVu Serif Condensed (4 file), quella con cui mPDF
  impagina il referto (`font-family: serif`); fino alla 1.2.1 si spedivano tutti e 20 i
  DejaVu. Lo zip passa da 9,1 a 4,7 MB (la JED accetta zip fino a 7 MB) e il build ora
  fallisce se supera il limite. Il referto è stato collaudato con i font rimasti.
- Dipendenze: `mpdf/psr-http-message-shim` e `mpdf/psr-log-aware-trait` dichiarano la
  licenza MIT ma non distribuiscono il file: il build aggiunge un `LICENSE.md` (testo in
  `bin/licenze-vendor/`). Tolti dal pacchetto i residui di sviluppo delle dipendenze
  (`build-phar.sh`, `psalm.xml`, `phpstan*.neon`, `phpunit.xml`, `ruleset.xml`, `docs/`,
  `dist/`, `other/`): l'elenco con i motivi è in `bin/non-spedito.txt`.
- Plugin: `plg_content_alboonline` 1.1.1 e `plg_task_alboonline` 1.4.1 (cambia solo il
  manifest: licenza, `authorUrl`, niente `php_minimum`).

### Progetto
- Aggiunto `publiccode.yml` in radice, validato con `publiccode-parser-go` 5.4.3,
  per l'inserimento nel catalogo del software open source per la PA di Developers
  Italia. Non entra nel pacchetto. Da aggiornare a ogni release (`softwareVersion`,
  `releaseDate`).

## [1.2.1] — 2026-07-20

Release di sicurezza. Sostituisce la 1.2.0: chi l'ha installata dovrebbe aggiornare. Nessun
cambiamento funzionale per l'uso normale — solo la chiusura di falle e due rinforzi.

### Sicurezza

- **Gli allegati di un atto «In Attesa» erano scaricabili prima della pubblicazione.** Un atto
  schedulato ma non ancora affisso è invisibile in tutto il frontend, eppure il download ne serviva
  comunque gli allegati a chiunque ne indovinasse l'id numerico — anche a un visitatore anonimo,
  aggirando la finestra di pubblicazione. Il gettone nell'URL è anti-CSRF, non un controllo
  d'accesso: chiunque ne ottiene uno valido da una qualsiasi pagina dell'albo. Ora il download
  applica lo stesso confine del resto del frontend — un atto «In Attesa» è raggiungibile solo in
  anteprima dal backend (`core.edit`), mai dal pubblico. La regola vive in un unico punto
  (`AlboonlineHelper::downloadDenial`) ed è coperta da un test che la esercita su tutti gli stati.

- **Il riordino degli atti (`saveOrderAjax`) girava senza gettone né permesso.** Era l'unica
  scrittura del backend priva di verifica anti-CSRF e di controllo dei permessi: una pagina esterna
  poteva far riordinare gli atti a un operatore loggato, e chiunque raggiungesse il backend poteva
  farlo a prescindere dai permessi. Aggiunti gettone e `core.edit.state`, come sul metodo omologo
  del core di Joomla.

- **Nome e username non messi in sicurezza in due campi del form.** I campi «creato da» e
  «modificato da» stampavano nome e username senza escape: un nome contenente HTML poteva eseguire
  codice nel browser di chi apriva la scheda dell'atto. Ora passano per `htmlspecialchars`.

## [1.2.0] — 2026-07-16

**Sostituisce la 1.0.0, che non andrebbe più installata**: i documenti firmati `.p7m` non si
caricavano e la verifica della firma era muta.

> *La 1.1.0 non è mai stata pubblicata: le sue correzioni sono qui dentro.*

Il filo comune di quasi tutti questi difetti è lo stesso: **fallivano in silenzio**. Nessun errore a
video, nessuna riga nei log — semplicemente non succedeva niente. In più erano invisibili in
sviluppo, perché i test esercitavano l'albero di lavoro e non il pacchetto spedito né l'interfaccia
reale. È per questo che sono arrivati fino a una release pubblica.

### Aggiunto

- **Pulsante «Carica» nella scheda allegati.** Aggiunge subito i file scelti, senza dover risalire al
  Salva della barra. Fa solo quello: non salva gli altri campi dell'atto e non tocca gli allegati già
  presenti.

- **Pulsante «Elimina» su ogni allegato.** Prima bisognava spuntare una casella e poi salvare. Ora si
  elimina la singola riga, con conferma. Su un atto blindato resta impossibile: il divieto è nel
  codice, non solo nel pulsante nascosto.

### Corretto

- **I documenti firmati `.p7m` non si caricavano affatto.** Il controllo sul tipo di file pretendeva
  un MIME inesistente (`application/p7m`): una busta CAdES viene riconosciuta come
  `application/octet-stream`, quindi **ogni** `.p7m` veniva rifiutato con «tipo di file non
  consentito», su qualunque server e con qualunque versione di PHP. Il referto firmato invece si
  caricava, perché lì lo stesso controllo era scritto correttamente: la regola esisteva in **due
  copie**, una giusta e una sbagliata. Ora è una sola.

- **Un file scartato veniva saltato in silenzio.** L'atto risultava «salvato» ma senza il suo
  allegato, e niente spiegava perché: è così che il rifiuto dei `.p7m` è rimasto invisibile. Ora ogni
  file non caricato compare a video con il motivo.

- **«Aggiungi un altro file» aggiungeva due righe per clic.** La stessa logica era duplicata in due
  script caricati entrambi. Rimasta una sola copia.

- **Dopo un'operazione sugli allegati si tornava sempre alla scheda «Dettagli».** Ora la scheda su cui
  si sta lavorando viene ricordata.

- **L'esito della verifica della firma non compariva affatto.** Il pacchetto non conteneva il file
  che disegna quel riquadro (`layouts/firma/esito.php`): non era dichiarato nel manifest, quindi non
  veniva installato. Joomla in questi casi non segnala nulla — restituisce una stringa vuota — così
  il riquadro spariva **in silenzio**, senza errori. Chi in 1.0.0 ha caricato un allegato firmato e
  non ha visto alcun esito: **non era il suo documento, era il nostro pacchetto**. La verifica della
  firma funzionava già; semplicemente non aveva modo di mostrarsi.

- **La guida inclusa nel pacchetto aveva un collegamento rotto**: il referto di esempio scaricabile
  (`esempi/referto-di-esempio.pdf`) non veniva spedito, quindi dalla guida offline dava «pagina non
  trovata». La stessa guida online funzionava, il che rendeva il difetto ancora più difficile da
  notare.

- **I due lavori pianificati restavano con le etichette in inglese** nello stesso scenario descritto
  qui sotto (italiano aggiunto a Joomla dopo l'installazione). Stessa causa, stessa correzione.

- **Il componente restava in inglese se l'italiano veniva aggiunto a Joomla dopo l'installazione.**
  Joomla installa i file di lingua di un'estensione nelle cartelle del core **solo se quella lingua è
  già presente**, altrimenti li scarta senza dirlo e non li recupera più: chi installava l'albo su un
  Joomla in inglese — il caso predefinito — e aggiungeva l'italiano in seguito si ritrovava
  l'interfaccia in inglese per sempre, senza un motivo visibile. Ora le traduzioni stanno **dentro il
  componente**, dove Joomla le cerca quando nel core non trova nulla: l'albo parla italiano in
  qualunque ordine lo si installi, e non si perdono più nemmeno se si disinstalla il pacchetto lingua
  italiano di Joomla.

- **Alcune etichette apparivano come codici** (`COM_ALBOONLINE_ALLEGATI_CARICA` al posto di
  «Carica») **aggiornando dalla 1.0.0.** La versione vecchia aveva lasciato i propri file di lingua
  nelle cartelle di Joomla, e quelli coprivano i nuovi: l'albo restava con le parole della versione
  precedente e ogni etichetta aggiunta dopo mostrava il proprio nome tecnico. L'aggiornamento ora si
  porta via i file che ha lasciato in giro. **Non serve fare nulla a mano.**

- **Su un Joomla in inglese la schermata Opzioni mostrava alcuni codici** al posto delle etichette:
  mancavano nove traduzioni inglesi.

## [1.0.0] — 2026-07-15

Prima release pubblica. Componente Joomla (5.1+ e 6) per la **pubblicità legale** delle Pubbliche
Amministrazioni italiane: gestisce il ciclo di vita di un atto all'albo pretorio — dalla redazione alla
defissione — con date certe, documenti sigillati e tutela della privacy.

### Funzionalità

- **Ciclo di vita completo dell'atto**: bozza → pubblicazione (numero di repertorio + data certa) →
  finestra di sicurezza (buffer) → blindatura automatica → defissione → archiviazione, governato da
  **due lavori pianificati** creati all'installazione.
- **Immutabilità dell'atto pubblicato**: dopo la blindatura, contenuto, date e allegati non si toccano;
  le correzioni si fanno per **rettifica** (nuovo atto collegato).
- **Referto di pubblicazione**: documento **congelato** e sigillato (impronta SHA-256) che attesta
  quando e per quanto un atto è stato pubblicato; ricaricabile in versione firmata (PAdES/CAdES).
- **Allegati**: PDF e P7M, con **verifica della firma** (integrità tecnica) e del **formato** (PDF/A,
  scansioni senza testo).
- **Privacy**: diritto all'oblio (art. 17 GDPR) con rimozione immediata o differita alla scadenza,
  avviso euristico sui **dati particolari** (art. 9 GDPR), deindicizzazione dagli archivi, e opzione di
  cancellazione fisica dei documenti. Ogni azione è **tracciata** nell'audit log (accountability).
- **Frontend accessibile**: elenco e archivio degli atti, **albero delle categorie** come widget ARIA,
  progettato secondo le WCAG 2.1 AA nel markup generato.
- **Configurabile e de-brandizzato**: ente emanante, tipologie di atto e durate, buffer, referto,
  permessi — tutto dalle Opzioni; nessun default brandizzato.
- **Guida completa** per i funzionari, integrata nel pacchetto.
- Compatibilità **Joomla 5.1+ e 6**, **PHP 8.3+**. Licenza **GPL-2.0-or-later**.
