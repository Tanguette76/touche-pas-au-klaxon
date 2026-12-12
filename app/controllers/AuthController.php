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
        $verification = password_verify($motDePasseSaisi,$resultat['mot_de_passe']);
        if ($verification === false)
        {
        echo 'Echec de la connexion, l adresse mail ou le mot de passe est incorrct';
        return;
        }
        session_regenerate_id(true);
        $_SESSION ['id_employe'] = $resultat['id_employe'];
        $_SESSION ['role'] = $resultat['role'];
        header('Location: index.php');
        exit;
    }
    
}