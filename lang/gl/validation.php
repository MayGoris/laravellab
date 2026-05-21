<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'O campo :attribute debe ser aceptado.',
    'accepted_if' => 'O campo :attribute debe ser aceptado cando :other é :value.',
    'active_url' => 'O campo :attribute non é un URL válido.',
    'after' => 'O campo :attribute debe ser unha data posterior a :date.',
    'after_or_equal' => 'O campo :attribute debe ser unha data posterior ou igual a :date.',
    'alpha' => 'O campo :attribute só pode conter letras.',
    'alpha_dash' => 'O campo :attribute só pode conter letras, números e guións.',
    'alpha_num' => 'O campo :attribute só pode conter letras e números.',
    'array' => 'O campo :attribute debe ser un array.',
    'ascii' => 'O campo :attribute só pode conter caracteres alfanuméricos e símbolos ASCII.',
    'before' => 'O campo :attribute debe ser unha data anterior a :date.',
    'before_or_equal' => 'O campo :attribute debe ser unha data anterior ou igual a :date.',
    'between' => [
        'array' => 'O campo :attribute debe ter entre :min e :max elementos.',
        'file' => 'O campo :attribute debe ter entre :min e :max quilobytes.',
        'numeric' => 'O campo :attribute debe estar entre :min e :max.',
        'string' => 'O campo :attribute debe ter entre :min e :max caracteres.',
    ],
    'boolean' => 'O campo :attribute debe ser verdadeiro ou falso.',
    'can' => 'O campo :attribute contén un valor non autorizado.',
    'confirmed' => 'O campo de confirmación :attribute non coincide.',
    'current_password' => 'O contrasinal non é correcto.',
    'date' => 'O campo :attribute non é unha data válida.',
    'date_equals' => 'O campo :attribute debe ser unha data igual a :date.',
    'date_format' => 'O campo :attribute non coincide co formato :format.',
    'decimal' => 'O campo :attribute debe ter :decimal casas decimais.',
    'declined' => 'O campo :attribute debe ser rexeitado.',
    'declined_if' => 'O campo :attribute debe ser rexeitado cando :other é :value.',
    'different' => 'Os campos :attribute e :other deben ser diferentes.',
    'digits' => 'O campo :attribute debe ter :digits díxitos.',
    'digits_between' => 'O campo :attribute debe ter entre :min e :max díxitos.',
    'dimensions' => 'O campo :attribute ten dimensións de imaxe inválidas.',
    'distinct' => 'O campo :attribute ten un valor duplicado.',
    'doesnt_end_with' => 'O campo :attribute non pode rematar cun dos seguintes valores: :values.',
    'doesnt_start_with' => 'O campo :attribute non pode empezar cun dos seguintes valores: :values.',
    'email' => 'O campo :attribute debe ser un enderezo de email válido.',
    'ends_with' => 'O campo :attribute debe rematar cun dos seguintes valores: :values.',
    'enum' => 'O :attribute seleccionado non é válido.',
    'exists' => 'O :attribute seleccionado non é válido.',
    'file' => 'O campo :attribute debe ser un ficheiro.',
    'filled' => 'O campo :attribute debe ter un valor.',
    'gt' => [
        'array' => 'O campo :attribute debe ter máis de :value elementos.',
        'file' => 'O campo :attribute debe ser maior que :value quilobytes.',
        'numeric' => 'O campo :attribute debe ser maior que :value.',
        'string' => 'O campo :attribute debe ter máis de :value caracteres.',
    ],
    'gte' => [
        'array' => 'O campo :attribute debe ter :value elementos ou máis.',
        'file' => 'O campo :attribute debe ser maior ou igual que :value quilobytes.',
        'numeric' => 'O campo :attribute debe ser maior ou igual que :value.',
        'string' => 'O campo :attribute debe ter :value caracteres ou máis.',
    ],
    'image' => 'O campo :attribute debe ser unha imaxe.',
    'in' => 'O :attribute seleccionado non é válido.',
    'in_array' => 'O campo :attribute non existe en :other.',
    'integer' => 'O campo :attribute debe ser un número enteiro.',
    'ip' => 'O campo :attribute debe ser un enderezo IP válido.',
    'ipv4' => 'O campo :attribute debe ser un enderezo IPv4 válido.',
    'ipv6' => 'O campo :attribute debe ser un enderezo IPv6 válido.',
    'json' => 'O campo :attribute debe ser unha cadea JSON válida.',
    'lowercase' => 'O campo :attribute debe estar en minúsculas.',
    'lt' => [
        'array' => 'O campo :attribute debe ter menos de :value elementos.',
        'file' => 'O campo :attribute debe ser menor que :value quilobytes.',
        'numeric' => 'O campo :attribute debe ser menor que :value.',
        'string' => 'O campo :attribute debe ter menos de :value caracteres.',
    ],
    'lte' => [
        'array' => 'O campo :attribute debe ter :value elementos ou menos.',
        'file' => 'O campo :attribute debe ser menor ou igual que :value quilobytes.',
        'numeric' => 'O campo :attribute debe ser menor ou igual que :value.',
        'string' => 'O campo :attribute debe ter :value caracteres ou menos.',
    ],
    'mac_address' => 'O campo :attribute debe ser un enderezo MAC válido.',
    'max' => [
        'array' => 'O campo :attribute non pode ter máis de :max elementos.',
        'file' => 'O campo :attribute non pode ser maior que :max quilobytes.',
        'numeric' => 'O campo :attribute non pode ser maior que :max.',
        'string' => 'O campo :attribute non pode ter máis de :max caracteres.',
    ],
    'max_digits' => 'O campo :attribute non pode ter máis de :max díxitos.',
    'mimes' => 'O campo :attribute debe ser un ficheiro do tipo: :values.',
    'mimetypes' => 'O campo :attribute debe ser un ficheiro do tipo: :values.',
    'min' => [
        'array' => 'O campo :attribute debe ter polo menos :min elementos.',
        'file' => 'O campo :attribute debe ser polo menos :min quilobytes.',
        'numeric' => 'O campo :attribute debe ser polo menos :min.',
        'string' => 'O campo :attribute debe ter polo menos :min caracteres.',
    ],
    'min_digits' => 'O campo :attribute debe ter polo menos :min díxitos.',
    'missing' => 'O campo :attribute debe estar ausente.',
    'missing_if' => 'O campo :attribute debe estar ausente cando :other é :value.',
    'missing_unless' => 'O campo :attribute debe estar ausente a menos que :other sexa :value.',
    'missing_with' => 'O campo :attribute debe estar ausente cando :values está presente.',
    'missing_with_all' => 'O campo :attribute debe estar ausente cando :values están presentes.',
    'multiple_of' => 'O campo :attribute debe ser un múltiplo de :value.',
    'not_in' => 'O :attribute seleccionado non é válido.',
    'not_regex' => 'O formato do campo :attribute non é válido.',
    'numeric' => 'O campo :attribute debe ser un número.',
    'password' => 'O contrasinal é incorrecto.',
    'present' => 'O campo :attribute debe estar presente.',
    'prohibited' => 'O campo :attribute está prohibido.',
    'prohibited_if' => 'O campo :attribute está prohibido cando :other é :value.',
    'prohibited_unless' => 'O campo :attribute está prohibido a menos que :other sexa :value.',
    'prohibits' => 'O campo :attribute prohibe :other estar presente.',
    'regex' => 'O formato do campo :attribute non é válido.',
    'required' => 'O campo :attribute é obrigatorio.',
    'required_array_keys' => 'O campo :attribute debe conter as chaves: :values.',
    'required_if' => 'O campo :attribute é obrigatorio cando :other é :value.',
    'required_if_accepted' => 'O campo :attribute é obrigatorio cando :other é aceptado.',
    'required_unless' => 'O campo :attribute é obrigatorio a menos que :other sexa :value.',
    'required_with' => 'O campo :attribute é obrigatorio cando :values está presente.',
    'required_with_all' => 'O campo :attribute é obrigatorio cando :values están presentes.',
    'required_without' => 'O campo :attribute é obrigatorio cando :values non está presente.',
    'required_without_all' => 'O campo :attribute é obrigatorio cando ningún dos :values está presente.',
    'same' => 'Os campos :attribute e :other deben coincidir.',
    'size' => [
        'array' => 'O campo :attribute debe ter :size elementos.',
        'file' => 'O campo :attribute debe ser :size quilobytes.',
        'numeric' => 'O campo :attribute debe ser :size.',
        'string' => 'O campo :attribute debe ter :size caracteres.',
    ],
    'starts_with' => 'O campo :attribute debe empezar cun dos seguintes valores: :values.',
    'string' => 'O campo :attribute debe ser unha cadea.',
    'timezone' => 'O campo :attribute debe ser unha zona horaria válida.',
    'unique' => 'O :attribute xa foi tomado.',
    'uploaded' => 'O :attribute non se puido subir.',
    'uppercase' => 'O campo :attribute debe estar en maiúsculas.',
    'url' => 'O campo :attribute debe ser un URL válido.',
    'ulid' => 'O campo :attribute debe ser un ULID válido.',
    'uuid' => 'O campo :attribute debe ser un UUID válido.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "rule.attribute" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
