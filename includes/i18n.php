<?php
/**
 * Localization helper for Dynamic Membership Registration
 * Supports English ('en') and Italian ('it')
 */

if (!defined('ABSPATH')) {
    exit;
}

class DMR_i18n {
    private static $translations = array(
        'en' => array(
            // Topbar & Nav
            'dashboard' => 'Dashboard',
            'logout' => 'Logout',
            'super_admin' => 'Super Admin',
            'registrations' => 'Registrations',
            'members' => 'Members',
            'config' => 'Config',
            'master' => 'Master',
            'member_type_forms' => 'Member Type Forms',
            'home' => 'Home',
            'about_us' => 'About Us',
            'category' => 'Category',
            'contact_us' => 'Contact Us',
            'login' => 'Login',
            'sign_in' => 'Sign In',
            'account_portal' => 'Account Portal',
            'username_or_email' => 'Username or Email Address',
            'password' => 'Password',
            'official_platform' => 'Official Membership Platform',
            'welcome_headline' => 'Welcome to Dynamic Membership System',
            'welcome_sub' => 'Fast, seamless, and category-tailored registration designed for seamless membership onboarding.',
            'browse_categories' => 'Browse Categories',
            'learn_more' => 'Learn More',
            'view_all_categories' => 'View All Categories',

            // Dashboard Overview
            'dashboard_overview' => 'Dashboard overview',
            'total_members' => 'TOTAL MEMBERS',
            'pending_registrations' => 'PENDING REGISTRATIONS',
            'configured_categories' => 'CONFIGURED CATEGORIES',
            'total_submissions' => 'TOTAL SUBMISSIONS',
            'member_growth_12m' => 'Member growth (last 12 months)',
            'loading_live_data' => 'Loading live data...',
            'new_members' => 'New members',
            'member_status_distribution' => 'Member Status Distribution',
            'members_by_category' => 'Members by Category (Master Type)',
            'number_of_members' => 'Number of Members',
            'member_type_master' => 'Member Type (Configured in Master)',

            // Tables & Actions
            'si_no' => 'SI No',
            'member_id' => 'Member ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'membership_type' => 'Membership Type',
            'status' => 'Status',
            'action' => 'Action',
            'actions' => 'Actions',
            'active' => 'Active',
            'pending' => 'Pending',
            'reject' => 'Reject',
            'rejected' => 'Rejected',
            'approved' => 'Approved',
            'search' => 'SEARCH',
            'search_ellipsis' => 'Search...',
            'search_registrations' => 'Search registrations...',
            'search_members' => 'Search members...',
            'filter_by_status' => 'Filter by status',
            'filter_by_member_type' => 'Filter by member type',
            'all_statuses' => 'All statuses',
            'all_types' => 'All types',
            'showing_entries' => 'Showing %d to %d of %d entries',
            'show' => 'Show',
            'previous' => 'Previous',
            'next' => 'Next',

            // Master Page
            'member_types' => 'Member Types',
            'add_new_member_type' => '+Add new member type',
            'code' => 'Code',
            'number_of_members_col' => 'Number Of Members',
            'type_name' => 'Type Name',
            'type_prefix' => 'Type Prefix',
            'start_number' => 'Start Number',
            'description' => 'Description',
            'save' => 'Save',
            'cancel' => 'Cancel',
            'close' => 'Close',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'tip_view' => 'View',
            'tip_edit' => 'Edit',
            'tip_delete' => 'Delete',
            'tip_approve' => 'Approve',
            'tip_reject' => 'Reject',
            'add_new_member_type_modal' => 'Add New Member Type',
            'member_type_name_req' => 'Member Type Name *',
            'member_type_prefix_req' => 'Member Type Prefix (Code) *',
            'member_type_start_req' => 'Member Type Start Number *',
            'member_type_start_help' => 'Example: 001 generates 001, 002... 0001 generates 0001, 0002...',
            'save_member_type' => 'Save Member Type',
            'member_type_details' => 'Member Type Details',
            'confirm_deletion' => 'Confirm Deletion',
            'yes_delete' => 'Yes, Delete',
            'create_new_form_title' => 'Create New Form',
            'select_new_member_type_help' => 'Select a newly created Member Type from Master to build its registration form:',
            'select_member_type_0_fields' => 'Select Member Type (0 Fields Configured) *',
            'continue_to_form_builder' => 'Continue to Form Builder &rarr;',
            'basic_information' => 'Basic Information',
            'submit_application' => 'Submit Application &rarr;',
            'enter_placeholder' => 'Enter placeholder text',
            'enter_label_name' => 'Enter the Label Name',
            'enter_section_name' => 'Enter Section Name',
            'select_def' => '-- Select --',
            'first_name_req' => 'First Name *',
            'last_name_req' => 'Last Name *',
            'email_req' => 'Email *',
            'phone_req' => 'Phone *',
            'gender_req' => 'Gender *',
            'enter_first_name' => 'Enter the First Name',
            'enter_last_name' => 'Enter the Last Name',
            'enter_email' => 'Enter your email',
            'enter_phone' => 'Enter phone number',

            // Forms & Builder Page
            'member_type_form_title' => 'Member Type Forms',
            'create_new_form' => '+Create new form',
            'form_member_type' => 'Forms for Members Type',
            'fields' => 'Fields',
            'last_changed' => 'Last Changed',
            'create_fields' => '+ Create Fields',
            'needs_form' => 'Needs Form',
            'form_builder' => 'Form Builder',
            'back_to_forms' => '&larr; Back to Member Type Forms',
            'add_new_section' => '+ Add New Section',
            'live_preview' => 'Live Preview',
            'save_form_layout' => 'Save Form Layout',
            'add_field' => '+ Add Field',
            'delete_section' => 'Delete Section',
            'add_another_field' => '+ Add Another Field to this Section',
            'label_name' => 'Label Name',
            'label_name_it' => 'Label Name (Italian)',
            'placeholder_it' => 'Placeholder (Italian)',
            'enter_label_name_it' => 'Enter Label in Italian (e.g. Nome)',
            'enter_placeholder_it' => 'Enter Placeholder in Italian (e.g. Inserisci il nome)',
            'configure_choices' => 'Configure Choices:',
            'option_value_en' => 'Option (English)',
            'option_value_it' => 'Option (Italian)',
            'enter_option_en' => 'Enter option in English (e.g. Male)',
            'enter_option_it' => 'Enter option in Italian (e.g. Maschio)',
            'add_option_value' => '+ Add Option Value',
            'input_field_type' => 'Input Field Type',
            'placeholder_default' => 'Placeholder / Default',
            'required' => 'Required',
            'drag_field' => 'DRAG FIELD',
            'half_width' => 'Half Width',
            'full_width' => 'Full Width',

            // Modals
            'registration_details' => 'Registration details',
            'member_details' => 'Member details',
            'na' => 'N/A',
            'membership_info' => 'Membership',
            'other_information' => 'Other information',
            'member_profile' => 'Member Profile',
            'edit_member' => 'Edit Member',
            'additional_submitted_info' => 'Additional Submitted Information',
            'email_address' => 'Email Address',
            'phone_number' => 'Phone Number',
            'current_status' => 'Current Status',
            'save_changes' => 'Save Changes',
            'yes_approve_member' => 'Yes, Approve Member',
            'yes_reject_delete' => 'Yes, Reject & Delete',
            'yes_delete_permanently' => 'Yes, Delete Permanently',
            'approve_registration_q' => 'Approve Registration?',
            'reject_registration_q' => 'Reject & Delete Registration?',
            'delete_member_q' => 'Delete Member?',
            'no_registrations_found' => 'No registrations found.',
            'no_members_found' => 'No members found.',
            'no_types_found' => 'No membership types found.'
        ),
        'it' => array(
            // Topbar & Nav
            'dashboard' => 'Pannello di controllo',
            'logout' => 'Esci',
            'super_admin' => 'Super Admin',
            'registrations' => 'Registrazioni',
            'members' => 'Soci',
            'config' => 'Configurazione',
            'master' => 'Principale',
            'member_type_forms' => 'Moduli per tipo di socio',
            'home' => 'Home',
            'about_us' => 'Chi siamo',
            'category' => 'Categorie',
            'contact_us' => 'Contatti',
            'login' => 'Accedi',
            'sign_in' => 'Accedi',
            'account_portal' => 'Portale Account',
            'username_or_email' => 'Nome utente o indirizzo email',
            'password' => 'Password',
            'official_platform' => 'Piattaforma Ufficiale di Registrazione',
            'welcome_headline' => 'Benvenuti nel Sistema di Iscrizione Dinamica',
            'welcome_sub' => 'Registrazione rapida, integrata e personalizzata in base alla categoria per una facile adesione.',
            'browse_categories' => 'Sfoglia le Categorie',
            'learn_more' => 'Scopri di Più',
            'view_all_categories' => 'Visualizza Tutte le Categorie',

            // Dashboard Overview
            'dashboard_overview' => 'Panoramica dashboard',
            'total_members' => 'TOTALE SOCI',
            'pending_registrations' => 'ISCRIZIONI IN ATTESA',
            'configured_categories' => 'CATEGORIE CONFIGURATE',
            'total_submissions' => 'RICHIESTE TOTALI',
            'member_growth_12m' => 'Crescita soci (ultimi 12 mesi)',
            'loading_live_data' => 'Caricamento dati...',
            'new_members' => 'Nuovi soci',
            'member_status_distribution' => 'Distribuzione Stato Soci',
            'members_by_category' => 'Soci per Categoria (Tipo Principale)',
            'number_of_members' => 'Numero di Soci',
            'member_type_master' => 'Tipo di Socio (Configurato in Principale)',

            // Tables & Actions
            'si_no' => 'N. Prog.',
            'member_id' => 'ID Socio',
            'first_name' => 'Nome',
            'last_name' => 'Cognome',
            'email' => 'Email',
            'phone' => 'Telefono',
            'membership_type' => 'Tipo di Socio',
            'status' => 'Stato',
            'action' => 'Azione',
            'actions' => 'Azioni',
            'active' => 'Attivo',
            'pending' => 'In attesa',
            'reject' => 'Rifiuta',
            'rejected' => 'Rifiutato',
            'approved' => 'Approvato',
            'search' => 'CERCA',
            'search_ellipsis' => 'Cerca...',
            'search_registrations' => 'Cerca registrazioni...',
            'search_members' => 'Cerca soci...',
            'filter_by_status' => 'Filtra per stato',
            'filter_by_member_type' => 'Filtra per tipo di socio',
            'all_statuses' => 'Tutti gli stati',
            'all_types' => 'Tutti i tipi',
            'showing_entries' => 'Visualizzati da %d a %d di %d voci',
            'show' => 'Mostra',
            'previous' => 'Precedente',
            'next' => 'Successivo',

            // Master Page
            'member_types' => 'Tipi di Socio',
            'add_new_member_type' => '+Aggiungi nuovo tipo di socio',
            'code' => 'Codice',
            'number_of_members_col' => 'Numero di Soci',
            'type_name' => 'Nome Tipo',
            'type_prefix' => 'Prefisso Tipo',
            'start_number' => 'Numero Iniziale',
            'description' => 'Descrizione',
            'save' => 'Salva',
            'cancel' => 'Annulla',
            'close' => 'Chiudi',
            'edit' => 'Modifica',
            'delete' => 'Elimina',
            'tip_view' => 'Visualizza',
            'tip_edit' => 'Modifica',
            'tip_delete' => 'Elimina',
            'tip_approve' => 'Approva',
            'tip_reject' => 'Rifiuta',
            'add_new_member_type_modal' => 'Aggiungi Nuovo Tipo di Socio',
            'member_type_name_req' => 'Nome Tipo di Socio *',
            'member_type_prefix_req' => 'Prefisso Tipo di Socio (Codice) *',
            'member_type_start_req' => 'Numero Iniziale Tipo di Socio *',
            'member_type_start_help' => 'Esempio: 001 genera 001, 002... 0001 genera 0001, 0002...',
            'save_member_type' => 'Salva Tipo di Socio',
            'member_type_details' => 'Dettagli Tipo di Socio',
            'confirm_deletion' => 'Conferma Eliminazione',
            'yes_delete' => 'Sì, Elimina',
            'create_new_form_title' => 'Crea Nuovo Modulo',
            'select_new_member_type_help' => 'Seleziona un tipo di socio appena creato dal modulo principale per configurare il modulo di iscrizione:',
            'select_member_type_0_fields' => 'Seleziona Tipo di Socio (0 Campi Configurati) *',
            'continue_to_form_builder' => 'Continua al Generatore di Moduli &rarr;',
            'basic_information' => 'Informazioni di Base',
            'submit_application' => 'Invia Domanda &rarr;',
            'enter_placeholder' => 'Inserisci testo segnaposto',
            'enter_label_name' => 'Inserisci il Nome Etichetta',
            'enter_section_name' => 'Inserisci Nome Sezione',
            'select_def' => '-- Seleziona --',
            'first_name_req' => 'Nome *',
            'last_name_req' => 'Cognome *',
            'email_req' => 'Email *',
            'phone_req' => 'Telefono *',
            'gender_req' => 'Genere *',
            'enter_first_name' => 'Inserisci il Nome',
            'enter_last_name' => 'Inserisci il Cognome',
            'enter_email' => 'Inserisci la tua email',
            'enter_phone' => 'Inserisci numero di telefono',

            // Forms & Builder Page
            'member_type_form_title' => 'Moduli per Tipo di Socio',
            'create_new_form' => '+Crea nuovo modulo',
            'form_member_type' => 'Modulo (Tipo di Socio)',
            'fields' => 'Campi',
            'last_changed' => 'Ultima Modifica',
            'create_fields' => '+ Crea Campi',
            'needs_form' => 'Modulo Richiesto',
            'form_builder' => 'Generatore di Moduli',
            'back_to_forms' => '&larr; Torna ai Moduli per Tipo di Socio',
            'add_new_section' => '+ Aggiungi Nuova Sezione',
            'live_preview' => 'Anteprima Live',
            'save_form_layout' => 'Salva Struttura Modulo',
            'add_field' => '+ Aggiungi Campo',
            'delete_section' => 'Elimina Sezione',
            'add_another_field' => '+ Aggiungi un Altro Campo a Questa Sezione',
            'label_name' => 'Nome Etichetta (Inglese)',
            'label_name_it' => 'Nome Etichetta (Italiano)',
            'placeholder_it' => 'Segnaposto (Italiano)',
            'enter_label_name_it' => 'Inserisci etichetta in italiano (es. Nome)',
            'enter_placeholder_it' => 'Inserisci segnaposto in italiano (es. Inserisci il nome)',
            'configure_choices' => 'Configura Scelte:',
            'option_value_en' => 'Opzione (Inglese)',
            'option_value_it' => 'Opzione (Italiano)',
            'enter_option_en' => 'Inserisci opzione in inglese (es. Male)',
            'enter_option_it' => 'Inserisci opzione in italiano (es. Maschio)',
            'add_option_value' => '+ Aggiungi Valore Opzione',
            'input_field_type' => 'Tipo di Campo',
            'placeholder_default' => 'Segnaposto / Predefinito',
            'required' => 'Obbligatorio',
            'drag_field' => 'TRASCINA CAMPO',
            'half_width' => 'Metà Larghezza',
            'full_width' => 'Intera Larghezza',

            // Modals
            'registration_details' => 'Dettagli registrazione',
            'member_details' => 'Dettagli socio',
            'na' => 'N/A',
            'membership_info' => 'Iscrizione',
            'other_information' => 'Altre informazioni',
            'member_profile' => 'Profilo Socio',
            'edit_member' => 'Modifica Socio',
            'additional_submitted_info' => 'Ulteriori Informazioni Inviate',
            'email_address' => 'Indirizzo Email',
            'phone_number' => 'Numero di Telefono',
            'current_status' => 'Stato Attuale',
            'save_changes' => 'Salva Modifiche',
            'yes_approve_member' => 'Sì, Approva Socio',
            'yes_reject_delete' => 'Sì, Rifiuta ed Elimina',
            'yes_delete_permanently' => 'Sì, Elimina Definitivamente',
            'approve_registration_q' => 'Approvare la registrazione?',
            'reject_registration_q' => 'Rifiutare ed eliminare la registrazione?',
            'delete_member_q' => 'Eliminare il socio?',
            'no_registrations_found' => 'Nessuna registrazione trovata.',
            'no_members_found' => 'Nessun socio trovato.',
            'no_types_found' => 'Nessun tipo di socio trovato.'
        )
    );

    public static function get_current_lang() {
        if (!empty($_GET['lang']) && in_array($_GET['lang'], array('en', 'it'))) {
            return sanitize_text_field($_GET['lang']);
        }
        if (!empty($_COOKIE['dmr_lang']) && in_array($_COOKIE['dmr_lang'], array('en', 'it'))) {
            return $_COOKIE['dmr_lang'];
        }
        return 'en';
    }

    public static function __($key, $lang = null) {
        if (!$lang) {
            $lang = self::get_current_lang();
        }
        if (isset(self::$translations[$lang][$key])) {
            return self::$translations[$lang][$key];
        }
        if (isset(self::$translations['en'][$key])) {
            return self::$translations['en'][$key];
        }
        return $key;
    }

    public static function render_language_switcher() {
        $curr = self::get_current_lang();
        ?>
        <div class="dmr-lang-switcher" style="display:inline-flex; align-items:center; background:#F1F5F9; padding:3px; border-radius:20px; border:1px solid #E2E8F0;">
            <button type="button" class="dmr-lang-btn <?php echo ($curr === 'it') ? 'active' : ''; ?>" onclick="dmrSwitchLanguage('it')" title="Italiano" style="border:none; background:<?php echo ($curr === 'it') ? '#D32F2F' : 'transparent'; ?>; color:<?php echo ($curr === 'it') ? '#FFFFFF' : '#64748B'; ?>; font-size:12px; font-weight:700; padding:4px 10px; border-radius:16px; cursor:pointer; display:inline-flex; align-items:center; gap:4px; transition:all 0.2s;">
                <span>IT</span>
            </button>
            <button type="button" class="dmr-lang-btn <?php echo ($curr === 'en') ? 'active' : ''; ?>" onclick="dmrSwitchLanguage('en')" title="English" style="border:none; background:<?php echo ($curr === 'en') ? '#D32F2F' : 'transparent'; ?>; color:<?php echo ($curr === 'en') ? '#FFFFFF' : '#64748B'; ?>; font-size:12px; font-weight:700; padding:4px 10px; border-radius:16px; cursor:pointer; display:inline-flex; align-items:center; gap:4px; transition:all 0.2s;">
                <span>EN</span>
            </button>
        </div>
        <?php
    }
}

function dmr_t($key) {
    return DMR_i18n::__($key);
}

