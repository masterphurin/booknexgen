<?php 
class bookclass {
    private int $id;
    private string $name;
    private string $phone;
    private string $email;
    private string $address;
    
public function __construct(int $id, string $name, string $phone, string $email, string $address) {
        $this->id = $id;
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
        $this->address = $address;
    }
    public function getId(): int {
        return $this->id;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getPhone(): string {
        return $this->phone;
    }
    public function getEmail(): string {
        return $this->email;
    }
    public function getAddress(): string {
        return $this->address;
    }
    public function toarray(): array {
        return
        [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address
        ];
    }
} 