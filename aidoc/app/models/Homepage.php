<?php
    
    class Homepage
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function addHomepagePart($data)
        {
            $this->db->query('INSERT INTO homepage_parts (homepage_part_title, homepage_part_image_link, align_part_image, homepage_part_description, homepage_part_order, show_in_header) VALUES(:homepage_part_title, :homepage_part_image_link, :align_part_image, :homepage_part_description, :homepage_part_order, :show_in_header)');
// Bind values
            $this->db->bind(':homepage_part_title', $data['homepage_part_title']);
            $this->db->bind(':homepage_part_image_link', $data['homepage_part_image_link']);
            $this->db->bind(':align_part_image', $data['align_part_image']);
            $this->db->bind(':homepage_part_description', $data['homepage_part_description']);
            $this->db->bind(':homepage_part_order', $data['homepage_part_order']);
            $this->db->bind(':show_in_header', $data['show_in_header']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepagePart($data)
        {
            $this->db->query('UPDATE homepage_parts SET homepage_part_title = :homepage_part_title, homepage_part_image_link = :homepage_part_image_link, align_part_image = :align_part_image, homepage_part_description = :homepage_part_description, homepage_part_order = :homepage_part_order, show_in_header = :show_in_header WHERE homepage_part_id = :homepage_part_id');
// Bind values
            $this->db->bind(':homepage_part_title', $data['homepage_part_title']);
            $this->db->bind(':homepage_part_image_link', $data['homepage_part_image_link']);
            $this->db->bind(':align_part_image', $data['align_part_image']);
            $this->db->bind(':homepage_part_description', $data['homepage_part_description']);
            $this->db->bind(':homepage_part_order', $data['homepage_part_order']);
            $this->db->bind(':show_in_header', $data['show_in_header']);
            $this->db->bind(':homepage_part_id', $data['homepage_part_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepagePartOrder($data)
        {
            $this->db->query('UPDATE homepage_parts SET homepage_part_order = :homepage_part_order WHERE homepage_part_id = :homepage_part_id');
// Bind values
            $this->db->bind(':homepage_part_order', $data['homepage_part_order']);
            $this->db->bind(':homepage_part_id', $data['homepage_part_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageParts()
        {
            $this->db->query("SELECT * FROM homepage_parts ORDER BY homepage_part_order Asc");
            return $this->db->resultSet();
        }
        
        public function getHomepagePartById($part_id)
        {
            $this->db->query("SELECT * FROM homepage_parts WHERE homepage_part_id = :homepage_part_id");
            $this->db->bind(':homepage_part_id', $part_id);
            return $this->db->single();
        }
        
        public function deleteHomepagePart($part_id)
        {
            $this->db->query("DELETE FROM homepage_parts WHERE homepage_part_id = :homepage_part_id");
            $this->db->bind(':homepage_part_id', $part_id);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
        public function updateHomepageStart($data)
        {
            $this->db->query('UPDATE homepage_start SET homepage_start_title = :homepage_start_title, homepage_start_description = :homepage_start_description, homepage_start_link = :homepage_start_link, homepage_start_link_description = :homepage_start_link_description WHERE homepage_start_id = :homepage_start_id');
// Bind values
            $this->db->bind(':homepage_start_title', $data['homepage_start_title']);
            $this->db->bind(':homepage_start_description', $data['homepage_start_description']);
            $this->db->bind(':homepage_start_link', $data['homepage_start_link']);
            $this->db->bind(':homepage_start_link_description', $data['homepage_start_link_description']);
            $this->db->bind(':homepage_start_id', $data['homepage_start_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepageStartImage($data)
        {
            $this->db->query('UPDATE homepage_start SET homepage_start_image = :homepage_start_image WHERE homepage_start_id = :homepage_start_id');
// Bind values
            $this->db->bind(':homepage_start_image', $data['homepage_start_image']);
            $this->db->bind(':homepage_start_id', $data['homepage_start_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageStart()
        {
            $this->db->query("SELECT * FROM homepage_start");
            return $this->db->single();
        }
        
        public function updateHomepageFeature($data)
        {
            $this->db->query('UPDATE homepage_features SET homepage_feature_heading = :homepage_feature_heading, homepage_feature_title = :homepage_feature_title, homepage_feature_description = :homepage_feature_description WHERE homepage_feature_id = :homepage_feature_id');
// Bind values
            $this->db->bind(':homepage_feature_heading', $data['homepage_feature_heading']);
            $this->db->bind(':homepage_feature_title', $data['homepage_feature_title']);
            $this->db->bind(':homepage_feature_description', $data['homepage_feature_description']);
            $this->db->bind(':homepage_feature_id', $data['homepage_feature_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageFeatures()
        {
            $this->db->query("SELECT * FROM homepage_features");
            return $this->db->single();
        }
        
        public function updateHomepagehowitworks($data)
        {
            $this->db->query('UPDATE homepage_howitworks SET homepage_howitworks_heading = :homepage_howitworks_heading, homepage_howitworks_title = :homepage_howitworks_title, homepage_howitworks_description = :homepage_howitworks_description, homepage_howitworks_link = :homepage_howitworks_link, homepage_howitworks_link_description = :homepage_howitworks_link_description, homepage_howitworks_video_link = :homepage_howitworks_video_link, homepage_howitworks_video_link_description = :homepage_howitworks_video_link_description WHERE homepage_howitworks_id = :homepage_howitworks_id');
// Bind values
            $this->db->bind(':homepage_howitworks_heading', $data['homepage_howitworks_heading']);
            $this->db->bind(':homepage_howitworks_title', $data['homepage_howitworks_title']);
            $this->db->bind(':homepage_howitworks_description', $data['homepage_howitworks_description']);
            $this->db->bind(':homepage_howitworks_link', $data['homepage_howitworks_link']);
            $this->db->bind(':homepage_howitworks_link_description', $data['homepage_howitworks_link_description']);
            $this->db->bind(':homepage_howitworks_video_link', $data['homepage_howitworks_video_link']);
            $this->db->bind(':homepage_howitworks_video_link_description', $data['homepage_howitworks_video_link_description']);
            $this->db->bind(':homepage_howitworks_id', $data['homepage_howitworks_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageHowItWorks()
        {
            $this->db->query("SELECT * FROM homepage_howitworks");
            return $this->db->single();
        }
        
        public function getHomepageHowItWorksSteps()
        {
            $this->db->query("SELECT * FROM homepage_howitworks_steps ORDER BY homepage_howitworks_step_order Asc");
            return $this->db->resultSet();
        }
        
        public function updateHomepagehowitworksSteps($data)
        {
            $this->db->query('UPDATE homepage_howitworks_steps SET homepage_howitworks_step_icon = :homepage_howitworks_step_icon, homepage_howitworks_step_title = :homepage_howitworks_step_title, homepage_howitworks_step_description = :homepage_howitworks_step_description WHERE homepage_howitworks_step_id = :homepage_howitworks_step_id');
// Bind values
            $this->db->bind(':homepage_howitworks_step_icon', $data['homepage_howitworks_step_icon']);
            $this->db->bind(':homepage_howitworks_step_title', $data['homepage_howitworks_step_title']);
            $this->db->bind(':homepage_howitworks_step_description', $data['homepage_howitworks_step_description']);
            $this->db->bind(':homepage_howitworks_step_id', $data['homepage_howitworks_step_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepagePricing($data)
        {
            $this->db->query('UPDATE homepage_pricing SET homepage_pricing_heading = :homepage_pricing_heading, homepage_pricing_title = :homepage_pricing_title, homepage_pricing_description = :homepage_pricing_description WHERE homepage_pricing_id = :homepage_pricing_id');
// Bind values
            $this->db->bind(':homepage_pricing_heading', $data['homepage_pricing_heading']);
            $this->db->bind(':homepage_pricing_title', $data['homepage_pricing_title']);
            $this->db->bind(':homepage_pricing_description', $data['homepage_pricing_description']);
            $this->db->bind(':homepage_pricing_id', $data['homepage_pricing_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepagePricing()
        {
            $this->db->query("SELECT * FROM homepage_pricing");
            return $this->db->single();
        }
        
        public function getHomepageTestimonials()
        {
            $this->db->query("SELECT * FROM homepage_testimonials ORDER BY homepage_testimonial_order Asc");
            return $this->db->resultSet();
        }
        
        public function addHomepageTestimonial($data)
        {
            $this->db->query('INSERT INTO homepage_testimonials (homepage_testimonial_title, homepage_testimonial_position, homepage_testimonial_icon, homepage_testimonial_description, homepage_testimonial_rating, homepage_testimonial_order) VALUES(:homepage_testimonial_title, :homepage_testimonial_position, :homepage_testimonial_icon, :homepage_testimonial_description, :homepage_testimonial_rating, :homepage_testimonial_order)');
// Bind values
            $this->db->bind(':homepage_testimonial_title', $data['homepage_testimonial_title']);
            $this->db->bind(':homepage_testimonial_position', $data['homepage_testimonial_position']);
            $this->db->bind(':homepage_testimonial_icon', $data['homepage_testimonial_icon']);
            $this->db->bind(':homepage_testimonial_description', $data['homepage_testimonial_description']);
            $this->db->bind(':homepage_testimonial_rating', $data['homepage_testimonial_rating']);
            $this->db->bind(':homepage_testimonial_order', $data['homepage_testimonial_order']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepageTestimonial($data)
        {
            $this->db->query('UPDATE homepage_testimonials SET homepage_testimonial_title = :homepage_testimonial_title, homepage_testimonial_image = :homepage_testimonial_image, homepage_testimonial_position = :homepage_testimonial_position, homepage_testimonial_description = :homepage_testimonial_description, homepage_testimonial_rating = :homepage_testimonial_rating, homepage_testimonial_order = :homepage_testimonial_order WHERE homepage_testimonial_id = :homepage_testimonial_id');
// Bind values
            $this->db->bind(':homepage_testimonial_title', $data['homepage_testimonial_title']);
            $this->db->bind(':homepage_testimonial_image', $data['homepage_testimonial_image']);
            $this->db->bind(':homepage_testimonial_position', $data['homepage_testimonial_position']);
            $this->db->bind(':homepage_testimonial_description', $data['homepage_testimonial_description']);
            $this->db->bind(':homepage_testimonial_rating', $data['homepage_testimonial_rating']);
            $this->db->bind(':homepage_testimonial_order', $data['homepage_testimonial_order']);
            $this->db->bind(':homepage_testimonial_id', $data['homepage_testimonial_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepageTestimonialOrder($data)
        {
            $this->db->query('UPDATE homepage_testimonials SET homepage_testimonial_order = :homepage_testimonial_order WHERE homepage_testimonial_id = :homepage_testimonial_id');
// Bind values
            $this->db->bind(':homepage_testimonial_order', $data['homepage_testimonial_order']);
            $this->db->bind(':homepage_testimonial_id', $data['homepage_testimonial_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageTestimonialById($testimonial_id)
        {
            $this->db->query("SELECT * FROM homepage_testimonials WHERE homepage_testimonial_id = :homepage_testimonial_id");
            $this->db->bind(':homepage_testimonial_id', $testimonial_id);
            return $this->db->single();
        }
        
        public function deleteHomepageTestimonial($testimonial_id)
        {
            $this->db->query("DELETE FROM homepage_testimonials WHERE homepage_testimonial_id = :homepage_testimonial_id");
            $this->db->bind(':homepage_testimonial_id', $testimonial_id);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateHomepageContactus($data)
        {
            $this->db->query('UPDATE homepage_contactus SET homepage_contactus_heading = :homepage_contactus_heading, homepage_contactus_title = :homepage_contactus_title, homepage_contactus_description = :homepage_contactus_description, homepage_contactus_email = :homepage_contactus_email WHERE homepage_contactus_id = :homepage_contactus_id');
// Bind values
            $this->db->bind(':homepage_contactus_heading', $data['homepage_contactus_heading']);
            $this->db->bind(':homepage_contactus_title', $data['homepage_contactus_title']);
            $this->db->bind(':homepage_contactus_description', $data['homepage_contactus_description']);
            $this->db->bind(':homepage_contactus_email', $data['homepage_contactus_email']);
            $this->db->bind(':homepage_contactus_id', $data['homepage_contactus_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageContactus()
        {
            $this->db->query("SELECT * FROM homepage_contactus");
            return $this->db->single();
        }
        
        public function getHomepageFooterBlock()
        {
            $this->db->query("SELECT * FROM homepage_footer_block");
            return $this->db->single();
        }
        
        public function updateHomepageFooterBlock($data)
        {
            $this->db->query('UPDATE homepage_footer_block SET homepage_footer_block_heading = :homepage_footer_block_heading, homepage_footer_block_title = :homepage_footer_block_title, homepage_footer_block_description = :homepage_footer_block_description, homepage_footer_block_link = :homepage_footer_block_link, homepage_footer_block_link_description = :homepage_footer_block_link_description, homepage_footer_block_link_icon = :homepage_footer_block_link_icon WHERE homepage_footer_block_id = :homepage_footer_block_id');
// Bind values
            $this->db->bind(':homepage_footer_block_heading', $data['homepage_footer_block_heading']);
            $this->db->bind(':homepage_footer_block_title', $data['homepage_footer_block_title']);
            $this->db->bind(':homepage_footer_block_description', $data['homepage_footer_block_description']);
            $this->db->bind(':homepage_footer_block_link', $data['homepage_footer_block_link']);
            $this->db->bind(':homepage_footer_block_link_description', $data['homepage_footer_block_link_description']);
            $this->db->bind(':homepage_footer_block_link_icon', $data['homepage_footer_block_link_icon']);
            $this->db->bind(':homepage_footer_block_id', $data['homepage_footer_block_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHomepageFooterBlockFeatures()
        {
            $this->db->query("SELECT * FROM homepage_footer_block_features ORDER BY homepage_footer_block_feature_order Asc");
            return $this->db->resultSet();
        }
        
        public function updateHomepageFooterBlockFeatures($data)
        {
            $this->db->query('UPDATE homepage_footer_block_features SET homepage_footer_block_feature_description = :homepage_footer_block_feature_description WHERE homepage_footer_block_feature_id = :homepage_footer_block_feature_id');
// Bind values
            $this->db->bind(':homepage_footer_block_feature_description', $data['homepage_footer_block_feature_description']);
            $this->db->bind(':homepage_footer_block_feature_id', $data['homepage_footer_block_feature_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
    }