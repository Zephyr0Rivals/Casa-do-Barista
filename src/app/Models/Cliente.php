<?php

namespace App\Models;

use App\Models\Depoimento;
use App\Models\Venda;
use illuminate\Database\Eloquent\Model;

// Classe do Laravel que permite autenticar um usuário
use Illuminate\Foundation\Auth\User as Authenticable;

// Trait do Sanctum que permite gerar e gerenciar tokens de API
use Laravel\Sanctum\HasApiTokens;

class Cliente extends Authenticable{
        
    /* -------------------------------------------------------------------------- */
    /*                     1 - AUTENTICAÇÃO DO LARAVEL SANCTUM                    */
    /* -------------------------------------------------------------------------- */
    /* ------------------ O HasApiTokens permite que o cliente ------------------ */
    /* ---------------- gere tokens de acesso. Esses tokens serão --------------- */
    /* -- utilizados pelo aplicativo para acessars as rotas protegidas da API. -- */

    
    use HasApiTokens;

    protected $table = 'tbl_cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = true;

    const CREATE_AT = 'data_criacao_cliente';
    const UPDATED_AT = 'data_atualizacao_cliente';

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'senha_cliente',
        'foto_cliente',
        'status_cliente',
    ];

    /*
    | O hidden impede que determinados campos sejam exibidos
    | quando o Model for convertido em JSON ou array.
    | A senha não deve ser enviada ao aplicativo.
    */

    protected $hidden = [
        'senha_cliente',
    ];

    /*
    | O casts permite definir como determinados atributos serão tratados pelo Laravel.
    | A opção 'hashed' aplica automaticamente um hash à senha quando um novo valor é atribuído pelo Eloquent.
    | Isso protege a senha armazenada no banco de dados.
    */

    protected function casts(): array{
        
        return [
            'senha_cliente' => 'hashed',
        ];

    }

    public function getAuthPasswordName(): string
    {
        return 'senha_cliente';
    }
    
    public function getAuthPassword(): string
    {
        return $this->senha_cliente;
    }
    
    public function ClienteDepoimento(): string
    {
        return $this->hasMany(
            Depoimento::class,
                'id_cliente',
                'id_cliente'
        );
    }
    
    // UM CLIENTE PODE TER MUITAS VENDAS 
    public function ClienteVenda(){
        return $this->hasMany(Venda::class, 'id_cliente', 'id_cliente');
    }

}