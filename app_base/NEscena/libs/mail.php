<?php
/**
 * KumbiaPHP web & app Framework
 *

 * Lib que utiliza Mail
 *
 * @category   KumbiaPHP
 * @package    Lib
 */
class Mail {
	private $mailFile = 'mail';
	public $admin = array();
    private $mailObj;
    public $Body;
    public $Subject;

    function __construct() {
        require VENDOR_PATH . "phpmailer/class.phpmailer.php";
        require VENDOR_PATH . "phpmailer/class.smtp.php";

        $this->mailObj = new PHPMailer();
        $this->mailObj->setLanguage("es");
        $this->mailObj->CharSet = 'UTF-8';
        //$this->mailObj->IsHTML(true);

        // Configuro SMPT
        $this->mailObj->isSMTP();
        $this->mailObj->SMTPOptions = array(
                                'ssl' => array(
                                'verify_peer' => false,
                                'verify_peer_name' => false,
                                'allow_self_signed' => true
                                                )
                                            );
        //$this->mailObj->SMTPDebug = 3;
        //$this->mailObj->Debugoutput = function($str, $level) { Logger::log("MAIL", "SMTP debug level $level; message: $str", "mail.txt"); };
    }

    function __destruct() {
        unset($mailObj);
    }

    public function mail() {
        return $mailObj;
    }

    public function start( $file = "", $cuenta ="Mail" ) {
        if ($file <> "" ) $this->mailFile = $file;

        $config = Config::read($this->mailFile);

        $this->admin["email"] = $config['Address'][$cuenta];
        $this->admin["nombre"] = $config['Address']['Nombre'];

        $this->mailObj->Host = $config['MailConfig']['Host'];
        $this->mailObj->Port = $config['MailConfig']['Port'];
        $this->mailObj->SMTPAuth = $config['MailConfig']['SMTPAuth'];
        //$this->mailObj->SMTPSecure = $config['MailConfig']['SMTPSecure'];
        $this->mailObj->Username = $config['MailConfig']['Username'];
        $this->mailObj->Password = $config['MailConfig']['Password'];

//Logger::log("MAIL", "Mail: " . $this->admin["email"], "mail.txt");
//Logger::log("MAIL", "Nombre: " . $this->admin["nombre"], "mail.txt");
//Logger::log("MAIL", "Host: " . $this->mailObj->Host, "mail.txt");
//Logger::log("MAIL", "Port: " . $this->mailObj->Port, "mail.txt");
//Logger::log("MAIL", "SMTPAuth: " . $this->mailObj->SMTPAuth, "mail.txt");
//Logger::log("MAIL", "Username: " . $this->mailObj->Username, "mail.txt");
//Logger::log("MAIL", "Password: " . $this->mailObj->Password, "mail.txt");
        return true;
    }

    public function ToUser($email, $nombre) {
        $this->mailObj->setFrom($this->admin["email"], $this->admin['nombre']);     // Add a recipient
        $this->mailObj->addAddress($email, $nombre);

        return $this->mailObj->addReplyTo($this->admin['email'], $this->admin['nombre']);     // Add a recipient
    }

    public function ToAdmin($email, $nombre) {
        $this->mailObj->setFrom($this->admin["email"], $this->admin['nombre']);     // Add a recipient
        $this->mailObj->addAddress($this->admin['email'], $this->admin['nombre']);

//Logger::log("MAIL", "Reply-To email: " . $email, "mail.txt");
//Logger::log("MAIL", "Reply-To nombre: " . $nombre, "mail.txt");
        return $this->mailObj->addReplyTo($email, $nombre);
    }

    public function send() {
        $this->mailObj->Body = $this->Body;
        $this->mailObj->Subject = $this->Subject;

//Logger::log("MAIL", "Body: " . $this->mailObj->Body, "mail.txt");
//Logger::log("MAIL", "Subject: " . $this->mailObj->Subject, "mail.txt");
        sleep(2);
        $retValue = $this->mailObj->send();

        $this->mailObj->ClearAllRecipients(); // clear all
        $this->mailObj->ClearReplyTos();

        return $retValue;
    }

    public function addAttachment($dir, $nombre) {
        return $this->mailObj->addAttachment($dir, $nombre);
    }
}
?>