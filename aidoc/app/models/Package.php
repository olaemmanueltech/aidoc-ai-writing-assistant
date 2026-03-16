<?php
    
    class Package
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getPackages()
        {
            $this->db->query("SELECT * FROM packages ORDER BY package_cost Asc");
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addPackage($data)
        {
            $this->db->query('INSERT INTO packages (openai_model, openai_images_model, package_maximum_result_length, package_name, package_cost , package_duration, package_words, accept_words_topup, package_images, accept_images_topup, accept_words_model_selection, accept_images_model_selection, package_duration_type) VALUES(:openai_model, :openai_images_model, :package_maximum_result_length, :package_name, :package_cost, :package_duration, :package_words, :accept_words_topup, :package_images, :accept_images_topup, :accept_words_model_selection, :accept_images_model_selection, :package_duration_type)');
// Bind values
            $this->db->bind(':openai_model', $data['openai_model']);
            $this->db->bind(':openai_images_model', $data['openai_images_model']);
            $this->db->bind(':package_maximum_result_length', $data['package_maximum_result_length']);
            $this->db->bind(':package_name', $data['package_name']);
            $this->db->bind(':package_cost', $data['package_cost']);
            $this->db->bind(':package_duration', $data['package_duration']);
            $this->db->bind(':package_words', $data['package_words']);
            $this->db->bind(':accept_words_topup', $data['accept_words_topup']);
            $this->db->bind(':package_images', $data['package_images']);
            $this->db->bind(':accept_images_topup', $data['accept_images_topup']);
            $this->db->bind(':accept_words_model_selection', $data['accept_words_model_selection']);
            $this->db->bind(':accept_images_model_selection', $data['accept_images_model_selection']);
            $this->db->bind(':package_duration_type', $data['package_duration_type']);
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updatePackage($data)
        {
            $this->db->query('UPDATE packages SET openai_model = :openai_model, openai_images_model = :openai_images_model, package_maximum_result_length = :package_maximum_result_length, package_name = :package_name, package_duration = :package_duration, package_words = :package_words, accept_words_topup = :accept_words_topup, package_images = :package_images, accept_images_topup = :accept_images_topup, accept_words_model_selection = :accept_words_model_selection, accept_images_model_selection = :accept_images_model_selection, package_duration_type = :package_duration_type, package_cost = :package_cost WHERE package_id = :package_id');
// Bind values
            $this->db->bind(':openai_model', $data['openai_model']);
            $this->db->bind(':openai_images_model', $data['openai_images_model']);
            $this->db->bind(':package_maximum_result_length', $data['package_maximum_result_length']);
            $this->db->bind(':package_name', $data['package_name']);
            $this->db->bind(':package_duration', $data['package_duration']);
            $this->db->bind(':package_words', $data['package_words']);
            $this->db->bind(':accept_words_topup', $data['accept_words_topup']);
            $this->db->bind(':package_images', $data['package_images']);
            $this->db->bind(':accept_images_topup', $data['accept_images_topup']);
            $this->db->bind(':accept_words_model_selection', $data['accept_words_model_selection']);
            $this->db->bind(':accept_images_model_selection', $data['accept_images_model_selection']);
            $this->db->bind(':package_duration_type', $data['package_duration_type']);
            $this->db->bind(':package_cost', $data['package_cost']);
            $this->db->bind(':package_id', $data['package_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updatePackageFeatured($data)
        {
            $this->db->query('UPDATE packages SET package_featured = :package_featured WHERE package_id = :package_id');
// Bind values
            $this->db->bind(':package_featured', $data['package_featured']);
            $this->db->bind(':package_id', $data['package_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageById($id)
        {
            $this->db->query('SELECT * FROM packages
WHERE package_id = :package_id');
            $this->db->bind(':package_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deletePackage($id)
        {
            $this->db->query('DELETE FROM packages WHERE package_id = :package_id');
// Bind values
            $this->db->bind(':package_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageFeatures()
        {
            $this->db->query("SELECT * FROM package_features ORDER BY package_feature_id Asc");
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addPackageFeature($data)
        {
            $this->db->query('INSERT INTO package_features (package_feature_description) VALUES(:package_feature_description)');
// Bind values
            $this->db->bind(':package_feature_description', $data['package_feature_description']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updatePackageFeature($data)
        {
            $this->db->query('UPDATE package_features SET package_feature_description = :package_feature_description WHERE package_feature_id = :package_feature_id');
// Bind values
            $this->db->bind(':package_feature_description', $data['package_feature_description']);
            $this->db->bind(':package_feature_id', $data['package_feature_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageFeatureById($id)
        {
            $this->db->query('SELECT * FROM package_features
WHERE package_feature_id = :package_feature_id');
            $this->db->bind(':package_feature_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deletePackageFeature($id)
        {
            $this->db->query('DELETE FROM package_features WHERE package_feature_id=:package_feature_id');
// Bind values
            $this->db->bind(':package_feature_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageItems($package_id)
        {
            $this->db->query("SELECT * FROM package_items WHERE package_id = :package_id ORDER BY package_item_id Asc");
            $this->db->bind(':package_id', $package_id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addPackageItem($data)
        {
            $this->db->query('INSERT INTO package_items (package_id, package_feature_id) VALUES(:package_id, :package_feature_id)');
// Bind values
            $this->db->bind(':package_id', $data['package_id']);
            $this->db->bind(':package_feature_id', $data['package_feature_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function deletePackageItem($data)
        {
            $this->db->query('DELETE FROM package_items WHERE package_id=:package_id AND package_feature_id=:package_feature_id');
// Bind values
            $this->db->bind(':package_id', $data['package_id']);
            $this->db->bind(':package_feature_id', $data['package_feature_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageTemplates($package_id)
        {
            $this->db->query("SELECT * FROM package_templates WHERE package_id = :package_id ORDER BY package_template_id Asc");
            $this->db->bind(':package_id', $package_id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addPackageTemplate($data)
        {
            $this->db->query('INSERT INTO package_templates (package_id, openai_template_id) VALUES(:package_id, :openai_template_id)');
// Bind values
            $this->db->bind(':package_id', $data['package_id']);
            $this->db->bind(':openai_template_id', $data['openai_template_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageTemplateById($id)
        {
            $this->db->query('SELECT * FROM package_templates
WHERE package_template_id = :package_template_id');
            $this->db->bind(':package_template_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deletePackageTemplate($id)
        {
            $this->db->query('DELETE FROM package_templates WHERE package_template_id=:package_template_id');
// Bind values
            $this->db->bind(':package_template_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageLanguages($package_id)
        {
            $this->db->query("SELECT * FROM package_languages WHERE package_id = :package_id ORDER BY package_language_id Asc");
            $this->db->bind(':package_id', $package_id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addPackageLanguage($data)
        {
            $this->db->query('INSERT INTO package_languages (package_id, openai_language_id) VALUES(:package_id, :openai_language_id)');
// Bind values
            $this->db->bind(':package_id', $data['package_id']);
            $this->db->bind(':openai_language_id', $data['openai_language_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPackageLanguageById($id)
        {
            $this->db->query('SELECT * FROM package_languages
WHERE package_language_id = :package_language_id');
            $this->db->bind(':package_language_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deletePackageLanguage($id)
        {
            $this->db->query('DELETE FROM package_languages WHERE package_language_id=:package_language_id');
// Bind values
            $this->db->bind(':package_language_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
        public function getDurationTypes()
        {
            $this->db->query("SELECT * FROM duration_types");
            return $this->db->resultSet();
        }
        
        
    }