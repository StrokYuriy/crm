<?php

class LeadProcessor
{
    private $amoV4Client;
    public function __construct($amoV4Client)
    {
        $this->amoV4Client = $amoV4Client;
    }

    public function budgetLeads(): void
    {
        try {
            $leads_client_confirm = $this->amoV4Client->GETAll("leads", [
                "filter[statuses][0][pipeline_id]" => 10219486,
                "filter[statuses][0][status_id]" => 80904338,
            ]);
            foreach ($leads_client_confirm as $lead) {
                $price = $lead['price'] ?? 0;
                if ($price > 5000) {
                    $update_data = [[
                        'id' => $lead['id'],
                        'status_id' => 80903750
                    ]];
                    $this->amoV4Client->POSTRequestApi('leads', $update_data, 'PATCH');
                }
            }
        } catch (Exception $e) {
            echo "❌ Ошибка: " . $e->getMessage() . "\n";
        }
    }

    public function copyLeads()
    {
        try {
            $leads_client_confirm = $this->amoV4Client->GETAll("leads", [
                "filter[statuses][0][pipeline_id]" => 10219486,
                "filter[statuses][0][status_id]" => 80937306,
                "filter[price]" => 4999,
            ]);

            foreach ($leads_client_confirm as $lead) {
                $client_notes = $this->amoV4Client->GETRequestApi("notes" , [
                    "filter[entity_id]" => $lead['id'],
                    "filter[entity_type]" => "leads"
                ]);
                $client_tasks = $this->amoV4Client->GETRequestApi("tasks", [
                    "filter[entity_id]" => $lead['id'],
                    "filter[entity_type]" => "leads"
                ]);
                $client_tasks = $client_tasks['_embedded']['tasks'] ?? [];
                $createLead = [[
                    'name' => $lead['name'] . ' (копия)',
                    'price' => $lead['price'],
                    //'id' => $lead['id'],
                    'pipeline_id' => 10219486,
                    'status_id' => 80903750,
                    'responsible_user_id' => $lead['responsible_user_id'],
                ]];

                $copyLead = $this->amoV4Client->POSTRequestApi('leads', $createLead, 'POST');
                $newLeadId = $copyLead['_embedded']['leads'][0]['id'];

                foreach ($client_tasks as $task) {
                        $createTask = [[
                            'entity_id' => (int)$newLeadId,
                            'entity_type' => 'leads',
                            'responsible_user_id' => $task['responsible_user_id'] ?? null,
                            'task_type_id' => $task['task_type_id'] ?? 1,
                            'text' => $task['text'] ?? '',
                            'complete_till' => $task['complete_till'] ?? time() + 86400,
                            'is_completed' => $task['is_completed'] ?? false,
                        ]];
                        $this->amoV4Client->POSTRequestApi('tasks', $createTask, 'POST');
                }

                foreach ($client_notes as $note) {
                    $createNote = [[
                        'entity_id' => (int)$newLeadId,
                        'entity_type' => 'leads',
                        'note_type' => $note['note_type'] ?? 'common',
                        'params' => $note['params'] ?? []
                    ]];
                    switch ($note['note_type'] ?? 'common') {
                        case 'common':
                            if (isset($note['params']['text'])) {
                                $createNote[0]['params']['text'] = $note['params']['text'];
                            }
                            break;

                        case 'call_in':
                        case 'call_out':
                            $createNote[0]['params'] = $note['params'] ?? [];
                            break;

                        case 'service_message':
                            $createNote[0]['params'] = $note['params'] ?? [];
                            break;
                    }
                    $this->amoV4Client->POSTRequestApi('tasks', $createNote, 'POST');
                }
            }

        } catch (Exception $e) {
            echo "❌ Ошибка: " . $e->getMessage() . "\n";
        }
    }
}
