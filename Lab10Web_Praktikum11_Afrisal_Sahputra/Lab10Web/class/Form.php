<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit = "Submit Form";
    private $jumField = 0;

    public function __construct($action, $submit)
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function displayForm()
    {
        echo "<form action='" . htmlspecialchars($this->action) . "' method='POST'>";
        for ($j = 0; $j < count($this->fields); $j++) {
            echo "<label>" . htmlspecialchars($this->fields[$j]['label']) . "</label>";
            if ($this->fields[$j]['type'] === 'textarea') {
                echo "<textarea name='" . htmlspecialchars($this->fields[$j]['name']) . "' rows='5' required>" . htmlspecialchars($this->fields[$j]['value']) . "</textarea>";
            } else {
                echo "<input type='" . htmlspecialchars($this->fields[$j]['type']) . "' name='" . htmlspecialchars($this->fields[$j]['name']) . "' value='" . htmlspecialchars($this->fields[$j]['value']) . "' required>";
            }
        }
        echo "<button type='submit'>" . htmlspecialchars($this->submit) . "</button>";
        echo "</form>";
    }

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[$this->jumField]['name']  = $name;
        $this->fields[$this->jumField]['label'] = $label;
        $this->fields[$this->jumField]['type']  = $type;
        $this->fields[$this->jumField]['value'] = $value;
        $this->jumField++;
    }
}
