<?php
class DomainModel extends \CodeIgniter\Model
{
    protected $table = 'viaggo_domain';
    protected $allowedFields = ['objext', 'code', 'label', 'language'];

    public function getLabel(string $code, string $lang = 'it'): string
    {
        $row = $this->where([
            'objext' => 'label',
            'code' => $code,
            'language' => $lang
        ])->first();

        return $row['label'] ?? $code;
    }

    public function getRangeLabel(string $objext, string $code, string $lang = 'it'): string
    {
        $row = $this->where([
            'objext' => $objext,
            'code' => $code,
            'language' => $lang
        ])->first();

        return $row['label'] ?? $code;
    }
}
?>