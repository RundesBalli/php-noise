<?php
/**
 * noise.php
 * 
 * A script for generating (random) noise background images.
 * 
 * @author    RundesBalli <github@rundesballi.com>
 * @copyright 2026 RundesBalli
 * @see       https://github.com/RundesBalli/php-noise
 */

/**
 * Version number
 */
const VERSION = '1.4.3';

/**
 * Configuration
 * 
 * These are the default values. They will be overwritten by valid parameters provided by the user.
 */
$config = [
  'tiles' => 50,          // Number of tiles per row and column. The image is square.
  'tileSize' => 7,        // Width and height of one tile in pixels.
  'multiplicator' => 1.5, // Factor for the brightness spacing between the colors.
  'steps' => 5,           // Number of colors below and above the reference color.

  // Directory in which the images are saved in CLI mode. It will be created automatically if it doesn't exist.
  'imageDir' => __DIR__.'/images',

  // Allowed range of the multiplicator, for CLI and browser. Higher values will be capped to the maximum.
  'multiplicatorMin' => 0.1,
  'multiplicatorMax' => 20,

  // Maximum values outside of the CLI, to prevent too big images. Higher values will be capped to these values.
  'max' => [
    'tiles' => 50,
    'tileSize' => 20,
    'steps' => 50,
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
$introText.= 'PHP noise image generator v'.VERSION."\n\n";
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
$help.= "--multi <value>\n\tFactor which increases or decreases the brightness spacing between the colors.\n\tAllowed values are floating point numbers with one decimal place from ".$config['multiplicatorMin'].' to '.$config['multiplicatorMax'].'. Higher values are capped to '.$config['multiplicatorMax'].".\n\tMore decimal places are rounded. The decimal separator can be a point or a comma.\n\tDefault: ".$config['multiplicator']."\n";
$help.= "--steps <value>\n\tIncreases or decreases the number of possible colors above and below the reference color.\n\tDefault: ".$config['steps']."\n\tIn CLI this value isn't capped. Outside of the CLI it's capped to ".$config['max']['steps'].".\n";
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
  $arg = [];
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
  if(preg_match('/^#?([0-9a-f]{6}|[0-9a-f]{3})$/iD', $hex, $result) !== 1) {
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
  return [
    'r' => hexdec(substr($digits, 0, 2)),
    'g' => hexdec(substr($digits, 2, 2)),
    'b' => hexdec(substr($digits, 4, 2)),
    'hex' => $hex,
  ];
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
  echo $introText;

  /**
   * Read arguments provided by CLI script call.
   */
  $input = getopt('hr:g:b:', ['help', 'tiles:', 'tileSize:', 'hex:', 'multi:', 'steps:']);

  /**
   * If the help is requested, show the help text and exit the script.
   */
  if(isset($input['h']) OR isset($input['help'])) {
    die($help);
  }

  /**
   * In CLI the values aren't capped.
   */
  $max = ['tiles' => NULL, 'tileSize' => NULL, 'steps' => NULL];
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
    header('Content-Type: text/plain');
    echo $introText;
    echo $help;
    echo "In a browser, you can simply provide those parameters via GET.\n";
    echo "The image is returned as a base64 string in a JSON output, together with a filename.\n\n";
    echo "Please report bugs to:\nhttps://github.com/RundesBalli/php-noise/issues\n";
    die();
  }

  /**
   * Outside of the CLI the values are capped.
   */
  $max = $config['max'];
}

/**
 * Read the numeric parameters. Missing or invalid values will be replaced by the default values.
 */
$config['tiles'] = readInt($input, 'tiles', $config['tiles'], 1, $max['tiles']);
$config['tileSize'] = readInt($input, 'tileSize', $config['tileSize'], 1, $max['tileSize']);
$config['steps'] = readInt($input, 'steps', $config['steps'], 1, $max['steps']);

/**
 * Read the multiplicator. A comma as decimal separator (e.g. "1,5") is converted to a point.
 * The value is rounded to one decimal place. Afterwards values below the minimum will be ignored
 * and values above the maximum will be capped.
 * 
 * User input is always a string at this point, even if it is a number ("1.5"). Anything else, e.g. an array
 * from "?multi[]=5", is invalid and will be ignored.
 */
if(isset($input['multi']) AND is_string($input['multi'])) {
  $newMulti = str_replace(',', '.', $input['multi']);
  if(is_numeric($newMulti)) {
    $newMulti = round(floatval($newMulti), 1);
    if($newMulti >= $config['multiplicatorMin']) {
      $config['multiplicator'] = min($newMulti, $config['multiplicatorMax']);
    }
  }
}

/**
 * Reference color
 * 
 * If a hex code is provided, the RGB values will be ignored. If the hex code is invalid, a random color will be generated.
 * An empty hex code is treated as not provided, because forms also submit empty fields.
 */
$hex = FALSE;
if(isset($input['hex']) AND $input['hex'] !== '') {
  if(is_string($input['hex'])) {
    $hex = hex2rgb($input['hex']);
  }
  $arg = colorPicker($hex !== FALSE ? $hex : []);
} else {
  $arg = colorPicker($input);
}

/**
 * Image dimensions in pixels. The image is square.
 */
$x = $config['tiles']*$config['tileSize'];
$y = $x;

/**
 * Color calculation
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

$colors = [];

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
 * Add the reference color itself.
 */
$colors[] = [$r, $g, $b];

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
  echo 'Possible colors generated: '.count($colors)."\n\n";
}

/**
 * Create the image. This fails if the image is too big for PHP or for the available memory.
 */
try {
  $im = @imagecreatetruecolor($x, $y);
} catch(Error $e) {
  $im = FALSE;
}
if($im === FALSE) {
  if($verbose == 1) {
    fwrite(STDERR, "Error: The image could not be created. It is probably too big:\n".$x.' x '.$y." pixels\n");
  } else {
    http_response_code(500);
  }
  exit(3);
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
    $draw_y = $draw_y+$config['tileSize'];
  }
  $draw_x = $draw_x+$config['tileSize'];
}

/**
 * Generate the filename. If a valid hex code is provided, it will be used instead of the RGB values.
 */
$filename = 'noise_'.($hex !== FALSE ? 'hex-'.$hex['hex'] : 'r'.$arg['r'].'-g'.$arg['g'].'-b'.$arg['b']);
$filename.= '-t'.$config['tiles'].'-tS'.$config['tileSize'].'-mu'.$config['multiplicator'].'-st'.$config['steps'].'_'.substr(md5(date('Y-m-d_H-i-s').microtime()), 0, 6).'.png';

/**
 * Save the image as a file (CLI) or return it as a base64 string in a JSON output (browser).
 */
if($verbose == 1) {
  /**
   * Create the image directory, if it doesn't exist.
   */
  if(!is_dir($config['imageDir']) AND !@mkdir($config['imageDir'], 0755, TRUE)) {
    fwrite(STDERR, "Error: The directory could not be created:\n".$config['imageDir']."\n");
    exit(1);
  }

  $path = $config['imageDir'].'/'.$filename;

  if(!@imagepng($im, $path)) {
    fwrite(STDERR, "Error: The image could not be saved. Please check the permissions of the directory:\n".$config['imageDir']."\n");
    exit(2);
  }
  echo "Output to:\n".realpath($path)."\n\n";
  echo "Please report bugs to:\nhttps://github.com/RundesBalli/php-noise/issues\n";
} else {
  /**
   * Catch the image output in a buffer, so that no temporary file is needed.
   */
  ob_start();
  imagepng($im);
  $image = ob_get_clean();
  header('Content-Type: application/json');
  echo json_encode([
    'filename' => $filename,
    'base64' => 'data:image/png;base64,'.base64_encode($image),
  ]);
}
?>
