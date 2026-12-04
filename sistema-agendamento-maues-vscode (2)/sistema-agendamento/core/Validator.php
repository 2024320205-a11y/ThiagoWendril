<?php
class Validator {
    public static function required(array $data, array $fields): array { $errors=[]; foreach($fields as $f) if (!isset($data[$f]) || trim((string)$data[$f])==='') $errors[]="Preencha o campo {$f}."; return $errors; }
    public static function email(string $email): bool { return filter_var($email, FILTER_VALIDATE_EMAIL) !== false; }
}
