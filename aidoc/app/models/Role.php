<?php
    
    class Role
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getRoles()
        {
            $this->db->query("SELECT *
FROM roles WHERE company_id = :company_id 
ORDER BY role_id Desc");
            $this->db->bind(':company_id', company_id());
            return $this->db->resultSet();
        }
        
        public function addRole($data)
        {
            $this->db->query('INSERT INTO roles (role_uid, company_id, role_added_by, role_name, role_date_added) VALUES(:role_uid, :company_id, :role_added_by, :role_name, :role_date_added)');
// Bind values
            $this->db->bind(':role_uid', uid());
            $this->db->bind(':company_id', company_id());
            $this->db->bind(':role_added_by', user_id());
            $this->db->bind(':role_name', $data['role_name']);
            $this->db->bind(':role_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function removeRolePermissions($role_id)
        {
            $this->db->query('DELETE FROM role_permissions WHERE role_id = :role_id');
//Bind values
            $this->db->bind(':role_id', $role_id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addRolePermissions($role_id, $permission_id)
        {
            $this->db->query('INSERT INTO role_permissions(role_id,permission_id) VALUES(:role_id, :permission_id)');
//Bind values
            $this->db->bind(':role_id', $role_id);
            $this->db->bind(':permission_id', $permission_id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateRole($data)
        {
            $this->db->query('UPDATE roles SET role_name = :role_name WHERE role_id = :role_id');
// Bind values
            $this->db->bind(':role_name', $data['role_name']);
            $this->db->bind(':role_id', $data['role_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getRoleById($id)
        {
            $this->db->query('SELECT *
FROM roles 
WHERE role_id = :role_id');
            $this->db->bind(':role_id', $id);
            
            return $this->db->single();
            
        }
        
        public function getRoleByName($role)
        {
            $this->db->query('SELECT * FROM roles WHERE role_name = :role_name');
// Bind value
            $this->db->bind(':role_name', $role);
            $row = $this->db->single();
// Check row
            if ($this->db->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        }
        
        public function deleteRole($id)
        {
            $this->db->query('DELETE FROM roles WHERE role_id = :role_id');
// Bind values
            $this->db->bind(':role_id', $id);
// Execute
            if ($this->db->execute()) {
                $this->deleteRolePermissions($id);
                return true;
            } else {
                return false;
            }
        }
        
        public function getPermissions($super = NULL)
        {
            $query = "SELECT * FROM permissions ";
            if (!isset($super)) {
                $query .= " WHERE is_super IS NULL ";
            }
            $this->db->query($query);
            return $this->db->resultSet();
        }
        
        public function getPermissionById($id)
        {
            $this->db->query('SELECT * FROM permissions WHERE permission_id = :permission_id');
            $this->db->bind(':permission_id', $id);
            return $this->db->single();
        }
        
        public function getPermissionByShortName($permission_shortname)
        {
            $this->db->query("SELECT * FROM permissions WHERE permission_shortname=:permission_shortname");
            $this->db->bind(':permission_shortname', $permission_shortname);
            return $this->db->single();;
        }
        
        public function getRoleSubPermissions($id)
        {
            $this->db->query("SELECT *,
sub_permissions.sub_permission_id as sub_permission_id 
FROM role_sub_permissions 
LEFT JOIN sub_permissions ON role_sub_permissions.sub_permission_id=sub_permissions.sub_permission_id 
WHERE role_sub_permissions.role_id=:role_id");
// Bind values
            $this->db->bind(':role_id', $id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function getRoleUsers($id)
        {
            $this->db->query("SELECT * FROM users WHERE role_id = :role_id");
// Bind values
            $this->db->bind(':role_id', $id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function getRolePermission($id, $permission_id)
        {
            $this->db->query("SELECT * FROM role_permissions WHERE role_id=:role_id AND permission_id=:permission_id");
// Bind values
            $this->db->bind(':role_id', $id);
            $this->db->bind(':permission_id', $permission_id);
            $row = $this->db->single();
            return $row;
        }
        
        public function getRolePermissions($role_id, $grouped = NULL)
        {
            $query = "SELECT ";
            $query .= " role_permissions.permission_id AS sub_permission_id,sub_permissions.sub_permission_id AS sub_sub_permission_id,role_permissions.permission_id,sub_permission_name,sub_permission_shortname ";
            $query .= "FROM role_permissions LEFT JOIN sub_permissions ON role_permissions.permission_id=sub_permissions.sub_permission_id ";
            $query .= "WHERE role_id =:role_id ";
            if (isset($grouped) && is_numeric($grouped)) {
                $query .= "AND permission_id =:permission_id ";
            } else {
                $query .= "GROUP BY role_permissions.permission_id, sub_permission_id";
            }
            $this->db->query($query);
// Bind values
            $this->db->bind(':role_id', $role_id);
            if (isset($grouped) && is_numeric($grouped)) {
                $this->db->bind(':permission_id', $grouped);
            }
            $results = $this->db->resultSet();
            return $results;
        }
        
        private function deleteRolePermissions($role_id)
        {
            $this->db->query("DELETE FROM role_permissions WHERE role_id=:role_id ");
// Bind values
            $this->db->bind(':role_id', $role_id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSubPermissionById($sub_permission_id)
        {
            $this->db->query("SELECT * FROM sub_permissions WHERE sub_permission_id=:sub_permission_id");
            $this->db->bind(':sub_permission_id', $sub_permission_id);
            $row = $this->db->single();
            return $row;
        }
        
        public function getSubPermissionByShortName($sub_permission_shortname)
        {
            $this->db->query("SELECT * FROM sub_permissions WHERE sub_permission_shortname=:sub_permission_shortname");
            $this->db->bind(':sub_permission_shortname', $sub_permission_shortname);
            $row = $this->db->single();
            return $row;
        }
        
        public function getSubPermissions($permission_id)
        {
            $this->db->query("SELECT * FROM sub_permissions WHERE permission_id=:permission_id");
            $this->db->bind(':permission_id', $permission_id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        
    }