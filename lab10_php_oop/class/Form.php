<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // $options : pilihan untuk select, radio, checkbox
    // $default : nilai awal (array untuk checkbox)
    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = null)
    {
        $allowed = ["text", "email", "date", "textarea", "select", "radio", "checkbox", "password"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "required" => $required, "default" => $default
        ];
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $n => $v) {
            echo '<input type="hidden" name="' . $this->e($n) . '" value="' . $this->e($v) . '">';
        }
        echo '<table>';

        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $field["default"];
            $text  = is_array($value) ? "" : (string)$value;
            $req   = $field["required"] ? " required" : "";
            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' *' : '') . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="6"' . $req . '>' . $this->e($text) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    echo '<option value="">-- Pilih --</option>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === $text) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === $text) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"'
                            . $chk . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    // required tidak dipasang per checkbox agar user tidak wajib mencentang semuanya.
                    // Kewajiban checkbox divalidasi di server.
                    $selected = array_map("strval", (array)$value);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $selected, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"'
                            . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    // Password sengaja tidak diisi ulang.
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="' . $field["type"] . '" name="' . $name . '" value="'
                        . $this->e($text) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
