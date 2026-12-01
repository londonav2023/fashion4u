<?php
declare(strict_types=1); 

/*
Model מחלקת בסיס
להתחברות לבסיס הנתונים
*/

//שם המחלקה
class dbClass {
	
	#region משתנים
	protected $host;
	protected $db;
	protected $charset;
	protected $user;
	protected $pass;
	protected $opt = array (
			PDO::ATTR_ERRMODE		=> PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC);
	protected $connection;
	#endregion
	
	#region בנאים
	public function __construct(string $host= "localhost", string $db = "fashion4u",
		string $charset = "utf8", string $user = "root", string $pass = "") {
					$this->host = $host;
					$this->db = $db;
					$this->charset = $charset;
					$this->user = $user;
					$this->pass = $pass;
		}
	#endregion
	
	#region פעולות	
	
	/* 1 */
	//התחברות לבסיס הנתונים
	protected function connect()
	{
			$dsn = "mysql:host=$this->host;dbname=$this->db;charset=$this->charset";
			$this->connection = new PDO($dsn, $this->user, $this->pass, $this->opt);
	}
	
	/* 2 */
	//התנתקות מבסיס הנתונים
	public function disconnect()
	{
			$this->connection = null;
	}
	#endregion
}


?>