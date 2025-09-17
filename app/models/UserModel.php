<?php

class UserModel
{

   
    private $users = [
        [
            'id' => 1,
            'email' => 'admin@admin.com',
            'password' => 'admin123', 
            'name' => 'Administrador Principal',
            'role' => 'admin'
        ],
        [
            'id' => 2,
            'email' => 'seguridad@seguridad.com',
            'password' => 'securidad123',
            'name' => 'Jefe de Seguridad',
            'role' => 'security'
        ],
        [
            'id' => 3,
            'email' => 'mantenimiento@mantenimiento.com',
            'password' => 'mantenimiento123',
            'name' => 'Supervisor de Mantenimiento',
            'role' => 'maintenance'
        ],
        [
            'id' => 4,
            'email' => 'residente@residente.com',
            'password' => 'residente123',
            'name' => 'Residente',
            'role' => 'resident'
        ]
    ];

   
    public function findUserByCredentials($email, $password)
    {
       
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        
        foreach ($this->users as $user) {
            if ($user['email'] === $email) {
                
                if ($user['password'] === $password) {
                   
                    $userData = $user;
                    unset($userData['password']);
                    return $userData;
                }
                break; 
            }
        }

        return false;
    }

   
    public function findUserById($userId)
    {
        foreach ($this->users as $user) {
            if ($user['id'] == $userId) {
             
                $userData = $user;
                unset($userData['password']);
                return $userData;
            }
        }

        return false;
    }

   
    public function getAllUsers()
    {
        $users = [];
        foreach ($this->users as $user) {
            $userData = $user;
            unset($userData['password']);
            $users[] = $userData;
        }

        return $users;
    }

    
    public function hasRole($userId, $role)
    {
        $user = $this->findUserById($userId);
        return $user && $user['role'] === $role;
    }
}
