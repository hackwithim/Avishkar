<?php
class Document {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // --- Folders ---
    public function getFolders($parent_id = null) {
        if ($parent_id === null) {
            $this->db->query('SELECT f.*, u.name as creator_name FROM admin_folders f JOIN users u ON f.created_by = u.id WHERE f.parent_id IS NULL ORDER BY f.name ASC');
        } else {
            $this->db->query('SELECT f.*, u.name as creator_name FROM admin_folders f JOIN users u ON f.created_by = u.id WHERE f.parent_id = :parent_id ORDER BY f.name ASC');
            $this->db->bind(':parent_id', $parent_id);
        }
        return $this->db->resultSet();
    }

    public function getFolderById($id) {
        $this->db->query('SELECT * FROM admin_folders WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getFolderBreadcrumbs($folder_id) {
        $breadcrumbs = [];
        $currentId = $folder_id;
        while($currentId) {
            $this->db->query('SELECT id, name, parent_id FROM admin_folders WHERE id = :id');
            $this->db->bind(':id', $currentId);
            $folder = $this->db->single();
            if ($folder) {
                array_unshift($breadcrumbs, $folder);
                $currentId = $folder->parent_id;
            } else {
                break;
            }
        }
        return $breadcrumbs;
    }

    public function addFolder($data) {
        $this->db->query('INSERT INTO admin_folders (name, parent_id, created_by) VALUES(:name, :parent_id, :created_by)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':parent_id', $data['parent_id'] ? $data['parent_id'] : null);
        $this->db->bind(':created_by', $data['created_by']);
        return $this->db->execute();
    }

    public function deleteFolder($id) {
        $this->db->query('DELETE FROM admin_folders WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // --- Documents ---
    public function getDocuments($folder_id = null) {
        if ($folder_id === null) {
            $this->db->query('
                SELECT d.*, u.name as uploader_name
                FROM admin_documents d
                JOIN users u ON d.uploaded_by = u.id
                WHERE d.folder_id IS NULL
                ORDER BY d.is_pinned DESC, d.created_at DESC
            ');
        } else {
            $this->db->query('
                SELECT d.*, u.name as uploader_name
                FROM admin_documents d
                JOIN users u ON d.uploaded_by = u.id
                WHERE d.folder_id = :folder_id
                ORDER BY d.is_pinned DESC, d.created_at DESC
            ');
            $this->db->bind(':folder_id', $folder_id);
        }
        return $this->db->resultSet();
    }

    public function getDocumentById($id) {
        $this->db->query('SELECT * FROM admin_documents WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addDocument($data) {
        $this->db->query('INSERT INTO admin_documents (folder_id, title, url, password, tag, uploaded_by) VALUES(:folder_id, :title, :url, :password, :tag, :uploaded_by)');
        $this->db->bind(':folder_id', $data['folder_id'] ? $data['folder_id'] : null);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':url', $data['url']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':tag', $data['tag'] ? $data['tag'] : null);
        $this->db->bind(':uploaded_by', $data['uploaded_by']);
        return $this->db->execute();
    }

    public function deleteDocument($id) {
        $this->db->query('DELETE FROM admin_documents WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function togglePin($id) {
        $this->db->query('UPDATE admin_documents SET is_pinned = NOT is_pinned WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
