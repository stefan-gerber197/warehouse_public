<?php if (!class_exists("Sql")){include("sql.php");} if (!class_exists("Box")){include("box.php");};
//Item ORM
class Item extends Box{

    //Unique Item attributes
    private $item_id;
    private $sku;
    private $description;
    private $inventory_count;
    private $storage_location;
    private $category;
    private $hold_units;
    private $tag;
    private $database_connection;
    
    //Item Getters

    public function get_item_id() { return $this->item_id;}
    public function get_storage_location() { return $this->storage_location;}
    public function get_sku() { return $this->sku;}
    public function get_description() { return $this->description;}
    public function get_inventory_count() { return $this->inventory_count;}
    public function get_category() { return $this->category;}
    public function get_hold_units() { return $this->hold_units;}
    public function get_tag() { return $this->tag;}

    //Item Setters
    public function set_item_id($value) { $this->item_id = $value; $this->update_attribute();}
    public function set_storage_location($value) { $this->storage_location = $value; $this->update_attribute();}
    public function set_sku($value) { $this->sku = $value; $this->update_attribute();}
    public function set_description($value) { $this->description = $value; $this->update_attribute();}
    public function set_inventory_count($value) { $this->inventory_count = $value; $this->update_attribute();}
    public function set_category($value) { $this->category = $value; $this->update_attribute();}
    public function set_hold_units($value) { $this->hold_units = $value; $this->update_attribute();}
    public function set_tag($value) { $this->tag = $value; $this->update_attribute();}
    public function set_length($value) {parent::set_length(round($value,2)); $this->update_attribute();}
    public function set_width($value) {parent::set_width(round($value,2)); $this->update_attribute();}
    public function set_height($value) {parent::set_height(round($value,2)); $this->update_attribute();}
    public function set_weight($value) {parent::set_weight(round($value,2)); $this->update_attribute();}


    public function __construct($item_id = "", $storage_location = "", $sku = "", $description = "",$inventory_count = "",$category = "",$hold_units = "",$tag = "", $name = "",$height = "",$width = "",$length = "", $weight = "") {
        parent::__construct($height, $width, $length, $weight, $name);
        $this->database_connection = Sql::connect();
        
    }

    //Function to sync item changes with database
    public function update_attribute() {
        if (isset($this->item_id)) {
            $this->database_connection->query("UPDATE item SET sku = ?, name = ?, description = ?, inventory_count = ?, storage_location = ?, length = ?, width = ?, height = ?, weight = ?, category = ?, hold_units = ?, tag = ? WHERE item_id = ?"
            ,"sssisddddsisi"
            ,$this->sku, $this->name, $this->description, $this->inventory_count, $this->storage_location, $this->length, $this->width, $this->height,$this->weight, $this->category, $this->hold_units, $this->tag, $this->item_id);  
        } else {
            $this->database_connection->query("INSERT INTO item (sku, name, description, inventory_count, storage_location, length, width, height, weight, category, hold_units, tag) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
            ,"sssisddddsis"
            ,$this->sku, $this->name, $this->description, $this->inventory_count, $this->storage_location, $this->length, $this->width, $this->height,$this->weight, $this->category, $this->hold_units, $this->tag);
            $result = $this->database_connection->query("SELECT item_id FROM item WHERE sku = ? AND name = ? AND description = ? AND inventory_count = ? AND storage_location = ? AND length = ? AND width = ? AND height = ? AND weight = ? AND category = ? AND hold_units = ? AND tag = ?"
            ,"sssisddddsis"
            ,$this->sku, $this->name, $this->description, $this->inventory_count, $this->storage_location, $this->length, $this->width, $this->height,$this->weight, $this->category, $this->hold_units, $this->tag);
            $this->item_id = ($result->fetch_assoc())['item_id'];
        }
    }
    
    public function get_item_data() {
        return [
            "item_id" => $this->item_id,
            "storage_location" => $this->storage_location,
            "sku" => $this->sku,
            "description" => $this->description,
            "inventory_count" => $this->inventory_count,
            "category" => $this->category,
            "hold_units" => $this->hold_units,
            "tag" => $this->tag,
            "name" => $this->name,
            "height" => $this->height,
            "width" => $this->width,
            "length" => $this->length,
            "weight" => $this->weight];
    
    
    }
    public function create_with_id($item_id) {
        $item = ($this->database_connection->query("SELECT * FROM item WHERE item_id = ?","i", $item_id))->fetch_assoc();
        $this->item_id = $item['item_id'];
        $this->sku = $item['sku'];
        $this->description = $item['description'];
        $this->inventory_count = $item['inventory_count'];
        $this->storage_location = $item['storage_location'];
        $this->category = $item['category'];
        $this->hold_units = $item['hold_units'];
        $this->tag = $item['tag'];
        $this->name = $item['name'];
        $this->height = $item['height'];
        $this->width = $item['width'];
        $this->length = $item['length'];
        $this->weight = $item['weight'];


    }

    


  } 
?>


