<?php

class DatabaseConnection {
    // Propriedades da classe
    private $dsn;
    private $username;
    private $password;
    private $options;
    
    // Instância única do Singleton
    private static $instance = null;
    
    // Conexão PDO
    private $connection;
    
    /**
     * Construtor privado para prevenir instanciação direta
     * @param string $dsn String de conexão com o banco
     * @param string $username Nome de usuário
     * @param string $password Senha
     * @param array $options Opções adicionais de conexão
     */
    private function __construct($dsn, $username, $password, $options = []) {
        $this->dsn = $dsn;
        $this->username = $username;
        $this->password = $password;
        $this->options = $options;
    }
    
    /**
     * Método estático para obter a instância única (Singleton)
     * @return DatabaseConnection Instância única da classe
     */
    public static function getInstance($dsn = null, $username = null, $password = null, $options = []) {
        if (self::$instance === null) {
            if ($dsn === null || $username === null) {
                throw new Exception("Parâmetros de conexão devem ser fornecidos na primeira instanciação");
            }
            self::$instance = new self($dsn, $username, $password, $options);
        }
        return self::$instance;
    }
    
    /**
     * Previne a clonagem da instância (Singleton)
     */
    private function __clone() {}
    
    /**
     * Previne a desserialização da instância (Singleton)
     */
    public function __wakeup() {}
    
    /**
     * Estabelece conexão com o banco de dados
     * @return PDO Objeto de conexão PDO
     */
    public function connect() {
        if ($this->connection === null) {
            try {
                $this->connection = new PDO(
                    $this->dsn, 
                    $this->username, 
                    $this->password, 
                    $this->options
                );
                
                // Configurar para lançar exceções em caso de erro
                $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                return $this->connection;
                
            } catch (PDOException $e) {
                throw new Exception("Erro na conexão com o banco de dados: " . $e->getMessage());
            }
        }
        return $this->connection;
    }
    
    /**
     * Executa uma consulta SQL no banco de dados
     * @param string $sql Consulta SQL a ser executada
     * @param array $params Parâmetros para a consulta preparada
     * @return mixed Resultados da consulta ou número de linhas afetadas
     */
    public function query($sql, $params = []) {
        if ($this->connection === null) {
            $this->connect();
        }
        
        try {
            $stmt = $this->connection->prepare($sql);
            
            if (!empty($params)) {
                $stmt->execute($params);
            } else {
                $stmt->execute();
            }
            
            // Verificar se é uma consulta SELECT
            if (stripos($sql, 'SELECT') === 0) {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            // Para INSERT, UPDATE, DELETE retorna o número de linhas afetadas
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            throw new Exception("Erro na execução da consulta: " . $e->getMessage());
        }
    }
    
    /**
     * Getters para as propriedades (opcional)
     */
    public function getDsn() {
        return $this->dsn;
    }
    
    public function getUsername() {
        return $this->username;
    }
    
    public function getOptions() {
        return $this->options;
    }
    
    /**
     * Fecha a conexão com o banco
     */
    public function close() {
        $this->connection = null;
    }
    
    /**
     * Destrutor - fecha a conexão automaticamente
     */
    public function __destruct() {
        $this->close();
    }
}