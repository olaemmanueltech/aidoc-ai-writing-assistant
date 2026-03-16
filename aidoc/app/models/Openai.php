<?php
    
    class Openai
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getOpenAiTemplates($is_custom=NULL)
        {
        	$query = "SELECT * FROM openai_templates ";
        	if(isset($is_custom)){
				$query .= " WHERE is_custom = :is_custom ";
			}
        	$query .= " ORDER BY openai_template_id Desc";
            $this->db->query($query);
        	if(isset($is_custom)){
				$this->db->bind(':is_custom', $is_custom);
			}
            return $this->db->resultSet();
        }
        
        public function getSelectedOpenAiTemplates($ids)
        {
            $ids = implode(', ', $ids);
            $this->db->query("SELECT * FROM openai_templates WHERE openai_template_id IN (" . $ids . ") ORDER BY openai_template_id Desc");
            return $this->db->resultSet();
        }
        
        public function addOpenAiTemplate($data)
        {
            $this->db->query('INSERT INTO openai_templates (openai_template_added_by, openai_template_title, openai_template_slug, openai_template_icon, openai_template_type, openai_template_prompt, openai_template_description, is_custom, openai_template_date_added) VALUES(:openai_template_added_by, :openai_template_title, :openai_template_slug, :openai_template_icon, :openai_template_type, :openai_template_prompt, :openai_template_description, :is_custom, :openai_template_date_added)');
// Bind values
            $this->db->bind(':openai_template_added_by', user_id());
            $this->db->bind(':openai_template_title', $data['openai_template_title']);
            $this->db->bind(':openai_template_slug', $data['openai_template_slug']);
            $this->db->bind(':openai_template_icon', $data['openai_template_icon']);
            $this->db->bind(':openai_template_type', 0);
            $this->db->bind(':openai_template_prompt', $data['openai_template_prompt']);
            $this->db->bind(':openai_template_description', $data['openai_template_description']);
            $this->db->bind(':is_custom', 1);
            $this->db->bind(':openai_template_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateOpenAiTemplate($data)
        {
            $this->db->query('UPDATE openai_templates SET openai_template_title=:openai_template_title, openai_template_slug = :openai_template_slug, openai_template_icon = :openai_template_icon, openai_template_type=:openai_template_type, openai_template_prompt=:openai_template_prompt, openai_template_description=:openai_template_description WHERE openai_template_id=:openai_template_id');
// Bind values
            $this->db->bind(':openai_template_title', $data['openai_template_title']);
            $this->db->bind(':openai_template_slug', $data['openai_template_slug']);
            $this->db->bind(':openai_template_icon', $data['openai_template_icon']);
            $this->db->bind(':openai_template_type', 0);
            $this->db->bind(':openai_template_prompt', $data['openai_template_prompt']);
            $this->db->bind(':openai_template_description', $data['openai_template_description']);
            $this->db->bind(':openai_template_id', $data['openai_template_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getOpenAiTemplateById($id)
        {
            $this->db->query('SELECT * FROM openai_templates
WHERE openai_template_id = :openai_template_id');
            $this->db->bind(':openai_template_id', $id);
            return $this->db->single();
        }
        
        public function getOpenAiTemplateBySlug($openai_template_slug)
        {
            $this->db->query('SELECT * FROM openai_templates WHERE openai_template_slug = :openai_template_slug');
            $this->db->bind(':openai_template_slug', $openai_template_slug);
            return $this->db->single();
        }
        
        public function getOpenAiTemplateByTitle($openai_template_title)
        {
            $this->db->query('SELECT * FROM openai_templates WHERE openai_template_title = :openai_template_title');
            $this->db->bind(':openai_template_title', $openai_template_title);
            return $this->db->single();
        }
        
        public function deleteOpenAiTemplate($id)
        {
            $this->db->query('DELETE FROM openai_templates WHERE openai_template_id = :openai_template_id');
// Bind values
            $this->db->bind(':openai_template_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getOpenAiTones()
        {
            $this->db->query("SELECT * FROM openai_tones ORDER BY openai_tone_id Desc");
            return $this->db->resultSet();
        }
        
        public function getOpenAiModels()
        {
            $this->db->query("SELECT * FROM openai_models WHERE openai_model_status_id = :openai_model_status_id ORDER BY openai_model_id Desc");
            $this->db->bind(':openai_model_status_id', 1);
            return $this->db->resultSet();
        }
        
        public function getOpenAiModel($openai_model)
        {
            $this->db->query('SELECT * FROM openai_models WHERE openai_model = :openai_model');
            $this->db->bind(':openai_model', $openai_model);
            return $this->db->single();
        }
        
        public function getOpenAiTemplateFields($openai_template_id)
        {
            $this->db->query('SELECT * FROM openai_template_fields WHERE openai_template_id = :openai_template_id');
            $this->db->bind(':openai_template_id', $openai_template_id);
            return $this->db->resultSet();
        }
        
        public function addOpenAiTemplateField($data)
        {
            $this->db->query('INSERT INTO openai_template_fields (openai_template_field_added_by, openai_template_id, openai_template_field_name, openai_template_field_label, openai_template_field_type, openai_template_field_placeholder, openai_template_field_required, openai_template_field_date_added) VALUES(:openai_template_field_added_by, :openai_template_id, :openai_template_field_name, :openai_template_field_label, :openai_template_field_type, :openai_template_field_placeholder, :openai_template_field_required, :openai_template_field_date_added)');
// Bind values
            $this->db->bind(':openai_template_field_added_by', user_id());
            $this->db->bind(':openai_template_id', $data['openai_template_id']);
            $this->db->bind(':openai_template_field_name', $data['openai_template_field_name']);
            $this->db->bind(':openai_template_field_label', $data['openai_template_field_label']);
            $this->db->bind(':openai_template_field_type', $data['openai_template_field_type']);
            $this->db->bind(':openai_template_field_placeholder', $data['openai_template_field_placeholder']);
            $this->db->bind(':openai_template_field_required', $data['openai_template_field_required']);
            $this->db->bind(':openai_template_field_date_added', now());
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateOpenAiTemplateField($data)
        {
            $this->db->query('UPDATE openai_template_fields SET openai_template_field_name=:openai_template_field_name, openai_template_field_label=:openai_template_field_label, openai_template_field_type = :openai_template_field_type, openai_template_field_placeholder = :openai_template_field_placeholder, openai_template_field_required=:openai_template_field_required WHERE openai_template_field_id=:openai_template_field_id');
// Bind values
            $this->db->bind(':openai_template_field_name', $data['openai_template_field_name']);
            $this->db->bind(':openai_template_field_label', $data['openai_template_field_label']);
            $this->db->bind(':openai_template_field_type', $data['openai_template_field_type']);
            $this->db->bind(':openai_template_field_placeholder', $data['openai_template_field_placeholder']);
            $this->db->bind(':openai_template_field_required', $data['openai_template_field_required']);
            $this->db->bind(':openai_template_field_id', $data['openai_template_field_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getOpenAiTemplateFieldById($id)
        {
            $this->db->query('SELECT * FROM openai_template_fields
WHERE openai_template_field_id = :openai_template_field_id');
            $this->db->bind(':openai_template_field_id', $id);
            return $this->db->single();
        }
        
        public function deleteOpenAiTemplateField($id)
        {
            $this->db->query('DELETE FROM openai_template_fields WHERE openai_template_field_id = :openai_template_field_id');
// Bind values
            $this->db->bind(':openai_template_field_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
    }