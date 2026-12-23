<?php
/**
 * noise.php
 * 
 * A script for generating (random) noise background images.
 * 
 * @author    RundesBalli <github@rundesballi.com>
 * @copyright 2022 RundesBalli
 * @version   1.2.2
 * @see       https://github.com/RundesBalli/php-noise
 */

/**
 * Configuration
 * 
 * These are the default values. They will be overwritten by valid parameters provided by the user.
 */
$config = [
  "tiles" => 50,          // Number of tiles per row and column. The image is square.
  "tileSize" => 7,        // Width and height of one tile in pixels.
  "borderWidth" => 0,     // Width of the grid between the tiles in pixels. 0 = no grid.
  "mode" => "brightness", // Color calculation mode: "brightness" or "around".
  "multiplicator" => 1.5, // Percentage spacing between the colors. Only used in brightness mode.
  "steps" => 5,           // Number of colors below and above the reference color. Only used in brightness mode.

  // Maximum values outside of the CLI, to prevent too big images. Higher values will be capped to these values.
  "max" => [
    "tiles" => 50,
    "tileSize" => 20,
    "borderWidth" => 15,
    "steps" => 50
  ],
];

/**
 * Intro text
 */
$introText = "       __                                                             
      /\\ \\                                       __                   
 _____\\ \\ \\___   _____              ___     ___ /\\_\\    ____     __   
/\\ '__`\\ \\  _ `\\/\\ '__`\\  _______ /' _ `\\  / __`\\/\\ \\  /',__\\  /'__`\\ 
\\ \\ \\L\\ \\ \\ \\ \\ \\ \\ \\L\\ \\/\\______\\/\\ \\/\\ \\/\\ \\L\\ \\ \\ \\/\\__, `\\/\\  __/ 
 \\ \\ ,__/\\ \\_\\ \\_\\ \\ ,__/\\/______/\\ \\_\\ \\_\\ \\____/\\ \\_\\/\\____/\\ \\____\\
  \\ \\ \\/  \\/_/\\/_/\\ \\ \\/           \\/_/\\/_/\\/___/  \\/_/\\/___/  \\/____/
   \\ \\_\\           \\ \\_\\                                              
    \\/_/            \\/_/\n\n";
// ASCII art generated with http://www.network-science.de/ascii/ (Font: larry3d)
$introText.= "PHP noise image generator v1.2.2\n\n";
$introText.= "Visit: https://RundesBalli.com\n";
$introText.= "       https://github.com/RundesBalli/php-noise\n\n";

/**
 * Help text
 */
$help = "Usage:\n";
$help.= "All parameters are optional.\n";
$help.= "-h, --help\n\tShows this help text and exits the script.\n";
$help.= "--hex <value>\n\tColor HEX Code\n\tPossible values: #000000-#FFFFFF\n\tThe leading hash (#) is optional. In CLI it has to be quoted, in a browser it has to be encoded as %23.\n\tIf the parameter is provided, the -r -g -b parameters will be ignored.\n\tIf the Hex-Code is invalid, a random color will be generated.\n";
$help.= "-r <value>, -g <value>, -b <value>\n\tRed, green, blue\n\tPossible values: 0-255\n\tIf one of the parameters is invalid or not provided, it will be generated randomly.\n\tIf the --hex parameter is provided, all three of these parameters will be ignored.\n";
$help.= "--tiles <value>\n\tNumber of tiles per row and column.\n\tThe image is square, therefore it has \$tiles x \$tiles tiles.\n\tDefault: ".$config['tiles']."\n\tIn CLI this value isn't capped. Outside of the CLI it's capped to ".$config['max']['tiles'].".\n";
$help.= "--tileSize <value>\n\tWidth and height of one tile in pixels.\n\tDefault: ".$config['tileSize']."\n\tIn CLI this value isn't capped. Outside of the CLI it's capped to ".$config['max']['tileSize'].".\n";
$help.= "--borderWidth <value>\n\tWidth of the grid which is drawn between the tiles in pixels.\n\tDefault: ".$config['borderWidth']."\n\tIn CLI this value isn't capped. Outside of the CLI it's capped to ".$config['max']['borderWidth'].".\n";
$help.= "--mode <value>\n\tColor calculation mode.\n\t1. brightness:\tCalculates the colors by brightness adjustments based on the reference color.\n\t2. around:\tCalculates the colors randomly around the reference color.\n\tDefault: ".$config['mode']."\n";
$help.= "--multi <value> (only in brightness mode)\n\tIncreases or decreases the percentage spacing between colors.\n\tAllowed values are positive floating point numbers with one decimal place, capped to 100.\n\tDefault: ".$config['multiplicator']."\n";
$help.= "--steps <value> (only in brightness mode)\n\tIncreases or decreases the number of possible colors above and below the reference color.\n\tDefault: ".$config['steps']."\n\tIn CLI this value isn't capped. Outside of the CLI it's capped to ".$config['max']['steps'].".\n";
$help.= "--base64\n\tExports the base64 string of the image in a JSON output.";
$help.= "\n";

/**
 * colorPicker function
 * 
 * Validates the provided RGB values. Each missing or invalid value will be replaced by a random value.
 * 
 * @param array $paramColors The colors provided by the user, with the keys r, g and b.
 * 
 * @return array The validated or randomly generated colors, with the keys r, g and b.
 */
function colorPicker(array $paramColors): array {
  $arg = array();
  $arg['r'] = (((isset($paramColors['r']) AND is_numeric($paramColors['r'])) AND (intval($paramColors['r']) >= 0 AND intval($paramColors['r']) <= 255)) ? intval($paramColors['r']) : random_int(0, 255));
  $arg['g'] = (((isset($paramColors['g']) AND is_numeric($paramColors['g'])) AND (intval($paramColors['g']) >= 0 AND intval($paramColors['g']) <= 255)) ? intval($paramColors['g']) : random_int(0, 255));
  $arg['b'] = (((isset($paramColors['b']) AND is_numeric($paramColors['b'])) AND (intval($paramColors['b']) >= 0 AND intval($paramColors['b']) <= 255)) ? intval($paramColors['b']) : random_int(0, 255));
  return $arg;
}

/**
 * hex2rgb function
 * 
 * Converts a hex code (3 or 6 digits, with or without a leading hash) to RGB.
 * 
 * @author    RundesBalli <webspam@rundesballi.com>
 * @copyright 2020 RundesBalli
 * @version   1.0
 * @license   MIT-License
 * @see       https://gist.github.com/RundesBalli/32f5491df25abb7fe0864e6447a26b75
 * @see       https://www.php.net/manual/en/function.hexdec.php#99478
 * @see       https://stackoverflow.com/questions/1636350/how-to-identify-a-given-string-is-hex-color-format/1637260#1637260
 * 
 * @param string $hex The hex string to be converted.
 * 
 * @return array|false The RGB array (keys: r, g, b, hex) or FALSE if the hex code is invalid.
 */
function hex2rgb(string $hex): array|false {
  if(preg_match("/^#?([0-9a-f]{6}|[0-9a-f]{3})$/iD", $hex, $result) !== 1) {
    return FALSE;
  }
  $hex = $result[1];

  /**
   * In a 3 digit hex code each digit stands for two identical digits, e.g. "abc" is "aabbcc".
   */
  if(strlen($hex) == 3) {
    $digits = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
  } else {
    $digits = $hex;
  }
  return array(
    "r" => hexdec(substr($digits, 0, 2)),
    "g" => hexdec(substr($digits, 2, 2)),
    "b" => hexdec(substr($digits, 4, 2)),
    "hex" => $hex
  );
}

/**
 * readInt function
 * 
 * Reads an integer parameter from the user input.
 * 
 * @param array    $input   The user input ($_GET or CLI options).
 * @param string   $key     The name of the parameter.
 * @param int      $default Used if the value is missing, not numeric or below the minimum.
 * @param int      $min     The lowest allowed value.
 * @param int|null $max     Higher values will be capped to this value. NULL means no cap.
 * 
 * @return int The validated value.
 */
function readInt(array $input, string $key, int $default, int $min, ?int $max): int {
  if(!isset($input[$key]) OR !is_numeric($input[$key])) {
    return $default;
  }
  $value = intval($input[$key]);
  if($value < $min) {
    return $default;
  }
  if($max !== NULL AND $value > $max) {
    return $max;
  }
  return $value;
}

/**
 * Check if the script is called via CLI or via browser.
 */
if(php_sapi_name() == 'cli') {
  /**
   * Script is called via CLI.
   */
  $verbose = 1;
  $base64 = 0;
  echo $introText;

  /**
   * Read arguments provided by CLI script call.
   */
  $input = getopt("hr:g:b:", array("help", "tiles:", "tileSize:", "borderWidth:", "mode:", "hex:", "multi:", "steps:"));

  /**
   * If the help is requested, show the help text and exit the script.
   */
  if(isset($input['h']) OR isset($input['help'])) {
    die($help);
  }

  /**
   * In CLI the values aren't capped.
   */
  $max = array("tiles" => NULL, "tileSize" => NULL, "borderWidth" => NULL, "steps" => NULL);
} else {
  /**
   * Script is called via browser.
   */
  $verbose = 0;
  $input = $_GET;

  /**
   * If the help is requested, show the help text and exit the script.
   */
  if(isset($input['h']) OR isset($input['help'])) {
    header("Content-Type: text/plain");
    echo $introText;
    echo $help;
    echo "In a browser, you can simply provide those parameters via GET.\n\n";
    echo "Please report bugs to:\nhttps://github.com/RundesBalli/php-noise/issues\n";
    die();
  }

  /**
   * Check if the image should be returned as a base64 string in a JSON output.
   */
  $base64 = (isset($input['base64']) ? 1 : 0);

  /**
   * Outside of the CLI the values are capped.
   */
  $max = $config['max'];
}

/**
 * Read the numeric parameters. Missing or invalid values will be replaced by the default values.
 */
$config['tiles'] = readInt($input, "tiles", $config['tiles'], 1, $max['tiles']);
$config['tileSize'] = readInt($input, "tileSize", $config['tileSize'], 1, $max['tileSize']);
$config['borderWidth'] = readInt($input, "borderWidth", $config['borderWidth'], 0, $max['borderWidth']);
$config['steps'] = readInt($input, "steps", $config['steps'], 1, $max['steps']);

/**
 * Check the color calculation mode. If the provided mode is unknown, the default mode is used.
 */
if(isset($input['mode']) AND in_array($input['mode'], array("brightness", "around"), TRUE)) {
  $config['mode'] = $input['mode'];
}

/**
 * Check if the provided multiplicator is above 0. It is a percentage, therefore it is capped to 100.
 */
if(isset($input['multi']) AND is_numeric($input['multi'])) {
  $newMulti = round(min(floatval($input['multi']), 100), 1);
  if($newMulti > 0) {
    $config['multiplicator'] = $newMulti;
  }
}

/**
 * Reference color
 * 
 * If a hex code is provided, the RGB values will be ignored. If the hex code is invalid, a random color will be generated.
 * An empty hex code is treated as not provided, because forms also submit empty fields.
 */
if(isset($input['hex']) AND $input['hex'] !== "") {
  $hex = (is_string($input['hex']) ? hex2rgb($input['hex']) : FALSE);
  if($hex) {
    $arg = colorPicker($hex);
    $filename = "noise_hex-".$hex['hex']."-t".$config['tiles']."-tS".$config['tileSize']."-bW".$config['borderWidth']."-m".($config['mode'] == "around" ? "A" : "B-mu".$config['multiplicator']."-st".$config['steps'])."_".md5(date("Y-m-d_H-i-s").microtime()).".png";
  } else {
    $arg = colorPicker(array());
  }
} else {
  $arg = colorPicker($input);
}

/**
 * Image dimensions in pixels
 * 
 * Every tile has a border on its right and bottom side, so the image can be repeated seamlessly as a background.
 */
$x = ($config['tiles']*$config['tileSize'])+($config['tiles']*$config['borderWidth']);
$y = $x;

/**
 * Color calculation mode
 */
if($config['mode'] == "around") {
  /**
   * "around" mode
   * 
   * Calculates the colors randomly around the reference color.
   * Every color channel gets a range of 20 possible values around the reference value.
   * If the range would exceed the minimum (0) or maximum (255), the lowest or highest 20 values will be used instead.
   */
  if($verbose == 1) {
    echo "Selected/generated colors (min|max):\n";
  }
  $color = array();
  foreach($arg AS $key => $val) {
    if($verbose == 1) {
      echo strtoupper($key).": ".$val." ";
    }
    if($val < 10) {
      $color[$key]['min'] = 0;
      $color[$key]['max'] = 19;
    } elseif($val > 245) {
      $color[$key]['min'] = 236;
      $color[$key]['max'] = 255;
    } else {
      /**
       * The reference value is not exactly in the middle of a range of 20 values. Therefore it is chosen
       * randomly whether the range has one more value below or above the reference value.
       */
      if(random_int(0, 1)) {
        $color[$key]['min'] = $val-9;
        $color[$key]['max'] = $val+10;
      } else {
        $color[$key]['min'] = $val-10;
        $color[$key]['max'] = $val+9;
      }
    }
    if($verbose == 1) {
      echo "(".$color[$key]['min']."|".$color[$key]['max'].")\n";
    }
  }
  if($verbose == 1) {
    echo "\n";
  }

  /**
   * Generate all possible colors. These are 20 x 20 x 20 = 8000 combinations.
   */
  $colors = array();
  for($i = $color['r']['min']; $i <= $color['r']['max']; $i++) {
    for($j = $color['g']['min']; $j <= $color['g']['max']; $j++) {
      for($k = $color['b']['min']; $k <= $color['b']['max']; $k++) {
        $colors[] = [$i, $j, $k];
      }
    }
  }
  if($verbose == 1) {
    echo "Possible colors generated: ".count($colors)."\n\n";
  }

  /**
   * Generate the random border color.
   */
  if($verbose == 1) {
    echo "Generated border color:\n";
  }
  $borderColor = array();
  foreach($color AS $key => $val) {
    $borderColor[$key] = random_int($val['min'], $val['max']);
    if($verbose == 1) {
      echo strtoupper($key).": ".$borderColor[$key]."\n";
    }
  }
  if($verbose == 1) {
    echo "\n";
  }

  /**
   * Delete the border color from the possible colors array, so that no tile has the same color as the border.
   */
  if(isset($colors[array_search([$borderColor['r'], $borderColor['g'], $borderColor['b']], $colors, true)])) {
    unset($colors[array_search([$borderColor['r'], $borderColor['g'], $borderColor['b']], $colors, true)]);
    if($verbose == 1) {
      echo "Info: Border color deleted from possible colors array.\n\n";
    }
  }
} else {
  /**
   * "brightness" mode
   * 
   * Calculates the colors by brightness adjustments based on the reference color.
   */

  /**
   * Reference color, selected by the user or generated randomly.
   */
  $r = $arg['r'];
  $g = $arg['g'];
  $b = $arg['b'];
  if($verbose == 1) {
    echo "Reference color:\nR: ".$r."\nG: ".$g."\nB: ".$b."\n\n";
  }

  $colors = array();

  /**
   * Generate the darker color shades below the reference color.
   */
  for($i=$config['steps'];$i>=1;$i--) {
    $r1 = round($r-($r/100*($i*$config['multiplicator'])), 0);
    if($r1 < 0) {
      $r1 = 0;
    }
    $g1 = round($g-($g/100*($i*$config['multiplicator'])), 0);
    if($g1 < 0) {
      $g1 = 0;
    }
    $b1 = round($b-($b/100*($i*$config['multiplicator'])), 0);
    if($b1 < 0) {
      $b1 = 0;
    }
    $colors[] = [$r1, $g1, $b1];
  }

  /**
   * If there are no borders, the script can use the reference color as a tile color.
   * Otherwise the reference color is used as $borderColor.
   */
  if($config['borderWidth'] == 0) {
    $colors[] = [$r, $g, $b];
  } else {
    if($verbose == 1) {
      echo "Border color: same as reference color.\nR: ".$r."\nG: ".$g."\nB: ".$b."\n\n";
    }
    $borderColor = ["r" => $r, "g" => $g, "b" => $b];
  }

  /**
   * Generate the brighter color shades above the reference color.
   */
  for($i=1;$i<=$config['steps'];$i++) {
    $r1 = round($r+($r/100*($i*$config['multiplicator'])), 0);
    if($r1 > 255) {
      $r1 = 255;
    }
    $g1 = round($g+($g/100*($i*$config['multiplicator'])), 0);
    if($g1 > 255) {
      $g1 = 255;
    }
    $b1 = round($b+($b/100*($i*$config['multiplicator'])), 0);
    if($b1 > 255) {
      $b1 = 255;
    }
    $colors[] = [$r1,$g1,$b1];
  }

  /**
   * Due to rounding, there can be duplicate colors in the array, especially with dark colors. These are removed here.
   */
  $colors = array_unique($colors, SORT_REGULAR);

  if($verbose == 1) {
    echo "Possible colors generated: ".count($colors)."\n\n";
  }
}

/**
 * Create the image.
 */
$im = imagecreatetruecolor($x, $y);

/**
 * Draw the grid between the tiles, if the border width is above 0.
 */
if($config['borderWidth'] > 0) {
  $draw_x = 0;
  $draw_y = 0;
  while($draw_x < $x) {
    $draw_x = $draw_x + $config['tileSize'];
    imagefilledrectangle($im, $draw_x, 0, ($draw_x + ($config['borderWidth']-1)), $y, imagecolorallocate($im, $borderColor['r'], $borderColor['g'], $borderColor['b']));
    $draw_x = $draw_x + $config['borderWidth'];
  }
  while($draw_y < $y) {
    $draw_y = $draw_y + $config['tileSize'];
    imagefilledrectangle($im, 0, $draw_y, $x, ($draw_y + ($config['borderWidth']-1)), imagecolorallocate($im, $borderColor['r'], $borderColor['g'], $borderColor['b']));
    $draw_y = $draw_y + $config['borderWidth'];
  }
}

/**
 * Draw the tiles column by column, each with a random color from the possible colors array.
 */
$draw_x = 0;
$draw_y = 0;
while($draw_x < $x) {
  $draw_y = 0;
  while($draw_y < $y) {
    $randomColor = $colors[array_rand($colors)];
    $tileColor = imagecolorallocate($im, $randomColor[0], $randomColor[1], $randomColor[2]);
    imagefilledrectangle($im, $draw_x, $draw_y, $draw_x+$config['tileSize']-1, $draw_y+$config['tileSize']-1, $tileColor);
    $draw_y = $draw_y+$config['tileSize']+$config['borderWidth'];
  }
  $draw_x = $draw_x+$config['tileSize']+$config['borderWidth'];
}

/**
 * Save the image (CLI) or output it (browser).
 */
if(empty($filename)) {
  /**
   * If a valid hex code is provided, the filename has already been generated above.
   */
  $filename = "noise_r".$arg['r']."-g".$arg['g']."-b".$arg['b']."-t".$config['tiles']."-tS".$config['tileSize']."-bW".$config['borderWidth']."-m".($config['mode'] == "around" ? "A" : "B-mu".$config['multiplicator']."-st".$config['steps'])."_".md5(date("Y-m-d_H-i-s").microtime()).".png";
}
if($verbose == 1) {
  imagePNG($im, "./images/".$filename);
  echo "Output to:\n".realpath("./images/".$filename)."\n\n";
  echo "Please report bugs to:\nhttps://github.com/RundesBalli/php-noise/issues\n";
} else {
  if($base64 == 1) {
    imagePNG($im, "/tmp/".$filename);
    header('Content-Type: application/json');
    $output = [
      'base64' => "data:image/png;base64,".base64_encode(file_get_contents("/tmp/".$filename))
    ];
    unlink("/tmp/".$filename);
    die(json_encode($output));
  } else {
    header('Content-Type: image/png');
    imagePNG($im);
  }
}
imagedestroy($im);
?>
