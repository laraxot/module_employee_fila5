<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Ore di lavoro',
        'group' => 'Gestione dipendenti',
    ],
    'resource' => [
        'label' => 'Ora di lavoro',
        'plural_label' => 'Ore di lavoro',
        'navigation_label' => 'Ore di lavoro',
    ],
    'fields' => [
        'employee_id' => [
            'label' => 'Dipendente',
            'placeholder' => 'Seleziona dipendente',
            'help' => 'Il dipendente a cui appartiene questa voce di orario di lavoro',
        ],
        'type' => [
            'label' => 'Tipo di voce',
            'placeholder' => 'Seleziona tipo di voce',
            'help' => 'Tipo di voce orario di lavoro',
            'options' => [
                'clock_in' => 'Entrata',
                'clock_out' => 'Uscita',
                'break_start' => 'Inizio pausa',
                'break_end' => 'Fine pausa',
            ],
        ],
        'timestamp' => [
            'label' => 'Data e ora',
            'placeholder' => 'Seleziona data e ora',
            'help' => 'Data e ora della voce orario di lavoro',
        ],
        'location_lat' => [
            'label' => 'Latitudine',
            'placeholder' => 'Latitudine GPS',
            'help' => 'Coordinata latitudine GPS',
        ],
        'location_lng' => [
            'label' => 'Longitudine',
            'placeholder' => 'Longitudine GPS',
            'help' => 'Coordinata longitudine GPS',
        ],
        'location_name' => [
            'label' => 'Nome località',
            'placeholder' => 'Ufficio, casa, cliente...',
            'help' => 'Nome descrittivo della località',
        ],
        'device_info' => [
            'label' => 'Informazioni dispositivo',
            'placeholder' => 'Dettagli dispositivo',
            'help' => 'Informazioni sul dispositivo utilizzato per questa voce',
        ],
        'photo_path' => [
            'label' => 'Foto',
            'placeholder' => 'Carica foto',
            'help' => 'Foto opzionale di verifica per questa voce',
        ],
        'status' => [
            'label' => 'Stato',
            'placeholder' => 'Seleziona stato',
            'help' => 'Stato di approvazione di questa voce',
            'options' => [
                'pending' => 'In attesa',
                'approved' => 'Approvato',
                'rejected' => 'Rifiutato',
            ],
        ],
        'approved_by' => [
            'label' => 'Approvato da',
            'placeholder' => 'Seleziona approvatore',
            'help' => 'Utente che ha approvato questa voce',
        ],
        'approved_at' => [
            'label' => 'Approvato il',
            'placeholder' => 'Data approvazione',
            'help' => 'Data e ora quando questa voce è stata approvata',
        ],
        'notes' => [
            'label' => 'Note',
            'placeholder' => 'Aggiungi note opzionali...',
            'help' => 'Note opzionali per questa voce',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea ora di lavoro',
            'success' => 'Voce orario di lavoro creata con successo',
            'error' => 'Impossibile creare la voce orario di lavoro',
        ],
        'edit' => [
            'label' => 'Modifica ora di lavoro',
            'success' => 'Voce orario di lavoro aggiornata con successo',
            'error' => 'Impossibile aggiornare la voce orario di lavoro',
        ],
        'delete' => [
            'label' => 'Elimina ora di lavoro',
            'success' => 'Voce orario di lavoro eliminata con successo',
            'error' => 'Impossibile eliminare la voce orario di lavoro',
            'confirmation' => 'Sei sicuro di voler eliminare questa voce orario di lavoro?',
        ],
        'view' => [
            'label' => 'Visualizza ora di lavoro',
        ],
        'timeclock' => [
            'label' => 'Timbratura',
        ],
        'clock_in' => [
            'label' => 'Entra',
            'success' => 'Entrata registrata con successo',
            'error' => 'Impossibile registrare l\'entrata',
        ],
        'clock_out' => [
            'label' => 'Esci',
            'success' => 'Uscita registrata con successo',
            'error' => 'Impossibile registrare l\'uscita',
        ],
        'break_start' => [
            'label' => 'Inizia pausa',
            'success' => 'Pausa iniziata con successo',
            'error' => 'Impossibile iniziare la pausa',
        ],
        'break_end' => [
            'label' => 'Termina pausa',
            'success' => 'Pausa terminata con successo',
            'error' => 'Impossibile terminare la pausa',
        ],
        'refresh' => [
            'label' => 'Aggiorna',
        ],
        'back_to_list' => [
            'label' => 'Torna alle ore di lavoro',
        ],
        'view_all_entries' => [
            'label' => 'Visualizza tutte le voci',
        ],
    ],
    'filters' => [
        'employee' => [
            'label' => 'Dipendente',
        ],
        'entry_type' => [
            'label' => 'Tipo di voce',
        ],
        'date_range' => [
            'label' => 'Intervallo di date',
            'from_date' => 'Da data',
            'to_date' => 'A data',
        ],
        'today' => [
            'label' => 'Solo oggi',
        ],
    ],
    'tabs' => [
        'all' => 'Tutte le voci',
        'today' => 'Oggi',
        'this_week' => 'Questa settimana',
        'clock_in' => 'Entrate',
        'clock_out' => 'Uscite',
    ],
    'pages' => [
        'timeclock' => [
            'title' => 'Timbratura dipendenti',
            'subtitle' => 'Traccia le tue ore di lavoro con un semplice click',
            'heading' => 'Timbratura',
        ],
        'dashboard' => [
            'title' => 'Dashboard ore di lavoro',
            'subtitle' => 'Panoramica delle ore di lavoro e statistiche',
        ],
    ],
    'widgets' => [
        'stats' => [
            'today' => [
                'label' => 'Oggi',
            ],
            'this_week' => [
                'label' => 'Questa settimana',
            ],
            'avg_day' => [
                'label' => 'Media/Giorno',
            ],
            'work_days' => [
                'label' => 'Giorni lavorativi',
            ],
        ],
        'progress' => [
            'weekly_progress' => 'Progresso settimanale',
            'target_hours' => ':percentage% di :target h obiettivo',
        ],
        'breakdown' => [
            'daily_breakdown' => 'Ripartizione giornaliera',
            'weekly_breakdown' => 'Ripartizione settimanale',
        ],
        'recent_entries' => [
            'title' => 'Voci recenti',
            'empty_state' => 'Nessuna voce recente',
        ],
    ],
    'status' => [
        'not_clocked_in' => 'Non timbrato',
        'clocked_in' => 'Timbrato in entrata',
        'on_break' => 'In pausa',
        'clocked_out' => 'Timbrato in uscita',
    ],
    'messages' => [
        'validation' => [
            'invalid_sequence' => 'Sequenza di voci non valida. Ultima voce: :last_entry. Azione prevista: :expected_action',
            'duplicate_entry' => 'Esiste già una voce con lo stesso timestamp e tipo per questo dipendente.',
            'outside_working_hours' => 'La timbratura è disponibile solo tra le :start e le :end',
            'invalid_time' => 'Gli orari di lavoro devono essere tra le :start e le :end',
        ],
        'success' => [
            'entry_recorded' => 'Registrato con successo: :action',
            'data_refreshed' => 'Dati aggiornati con successo',
        ],
        'error' => [
            'user_not_found' => 'Utente non trovato',
            'invalid_action' => 'Questa azione non è valida in base al tuo stato attuale',
            'failed_to_record' => 'Impossibile registrare la voce oraria: :error',
        ],
        'empty_states' => [
            'no_entries_today' => 'Nessuna voce registrata oggi',
            'no_recent_entries' => 'Nessuna voce recente',
        ],
    ],
    'summary' => [
        'total_hours_worked' => 'Ore totali lavorate',
        'current_status' => 'Stato attuale',
        'total_entries' => 'Voci totali',
        'todays_summary' => 'Riepilogo di oggi',
        'todays_entries' => 'Voci di oggi',
        'last_entry' => 'Ultima voce: :type alle :time',
    ],
    'quick_actions' => [
        'title' => 'Azioni rapide',
        'refresh_data' => 'Aggiorna dati',
        'time_clock' => 'Timbratura',
        'view_all' => 'Visualizza tutte le voci',
    ],
    'dashboard' => [
        'overview' => [
            'label' => 'Panoramica',
        ],
        'period_month' => [
            'label' => 'Questo mese',
        ],
        'progress_of_target' => [
            'label' => ':percentage% dell\'obiettivo di :target',
        ],
        'week_number' => [
            'label' => 'Settimana :number',
        ],
    ],
    'timeclock' => [
        'notes' => [
            'label' => 'Note (facoltative)',
            'placeholder' => 'Aggiungi una nota per questa voce...',
        ],
    ],
];
