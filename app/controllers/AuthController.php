<?php 

class AuthController 
{
    private Employe $employe; 

    public function __construct(Employe $employe)
    {
    $this->employe = $employe;
    }

    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $motDePasseSaisi = $_POST['mot_de_passe'] ?? '';
        $resultat = $this->employe->getEmployeByEmail($email);
        if ($resultat === null) 
        {
        echo'Echec de la connexion, l adresse mail ou le mot de passe est incorrct';
        return;
        }
        
    }
    
}