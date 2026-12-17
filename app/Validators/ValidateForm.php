<?php

namespace App\Validators;

use Respect\Validation\Validator as v;
use Respect\Validation\Exceptions\NestedValidationException;

class ValidateForm
{
    public function validate(array $data): array
    {
        $validator = v::key('Nome_Usuário', v::notEmpty()->setName('Nome de Usuário')->setTemplate('O campo {{name}} é obrigatório.'))
            ->key('Email', v::allOf(
                v::notEmpty(),
                v::email()
                )   ->setName('E-mail')
                    ->setTemplate('O campo {{name}} é obrigatório.'))
            ->key('data_nasc', v::allOf(
                v::notEmpty(),
                v::date('Y-m-d')
            )
                ->setName('Data de Nascimento')->setTemplate('O campo {{name}} é obrigatório.'))
            ->key('Senha', v::allOf(
                v::notEmpty(),
                v::length(6, null)
            )
                ->setName('Senha')
                ->setTemplate('O campo {{name}} é obrigatório.'));

        try {
            $validator->assert($data);
            return [];
        } catch (NestedValidationException $e) {
            return $e->getMessages([
                'E-mail'    => 'O {{name}} informado não é válido.',
                'Data de Nascimento'     => 'A {{name}} informada não é válida.',
                'length'   => 'A {{name}} deve ter no mínimo 6 caracteres.'
            ]);
        }
    }
}
