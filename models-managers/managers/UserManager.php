<?php
    class UserManager extends AbstractManager {
        public function __construct()
        {
        parent::__construct();
        }
        public function create(User $user):User
        {
            $query = $this->db->prepare("INSERT INTO users(firstName, lastName, email, password, created_at) VALUES (:firstName, :lastName, :email, :password, :created_at)");
            $parameters = [
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword(),
                'created_at'=> $user->getCreatedAt()
            ];
            $query->execute($parameters);
            $id = $this->db->lastInsertId();
            $user->setId($id);
            return $user;
        }
        
        public function update(User $user):User
        {
            $query = $this->db->prepare("UPDATE users SET firstName = :firstName, lastName = :lastName, email = :email, password = :password, created_at = :created_at WHERE id = :id");
            $parameters = [
                'id' => $user->getId(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword(),
                'created_at'=> $user->getCreatedAt()
            ];
            $query->execute($parameters);
            return $user;
        }
        
        public function delete(USER $user){
            
            $query = $this -> db -> prepare("DELETE FROM users WHERE id = :id");
            
            $parameters = [
                "id" => $user -> getId(),
            ];
            
            $query -> execute($parameters);
            
        }
        
        public function findOne(int $id) : ?User{
            $query = $this -> db -> prepare("SELECT * FROM users WHERE id = :id");
            
            $parameters = [
                "id" => $id
            ];
            
            $query -> execute($parameters);
            $results = $query -> fetch(PDO::FETCH_ASSOC);
            
            if($results!== false){
                $user = new User($results["firstName"], $results["lastName"], $results["email"], $results["password"], $results["created_at"], $results["id"]);
                return $user;
            }
            else{
                return null;
            }
        }
        
        public function findAll() : array{
            $query = $this -> db -> prepare("SELECT * FROM users");
            
            $query -> execute();
            $results = $query -> fetchAll(PDO::FETCH_ASSOC);
            
            $users = [];
            
            foreach($results as $result){
                $users[] = new User($result["firstName"], $result["lastName"], $result["email"], $result["password"], $result["created_at"], $result["id"],);
            }
            
            return $users;
        }
    }
?>