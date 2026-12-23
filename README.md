<h1 align="center">php-noise</h1>
<p align="center">A script for generating (random) noise background images.<br>
:globe_with_meridians: Homepage: <a href="https://php-noise.com">php-noise.com</a> - :octocat: <a href="https://github.com/RundesBalli/php-noise.com/">GitHub Repository</a></p>

<p align="center">
<img src="/examples/noise_1.png?raw=true"> 
<img src="/examples/noise_2.png?raw=true"> 
<img src="/examples/noise_3.png?raw=true"> 
<img src="/examples/noise_4.png?raw=true"> 
<img src="/examples/noise_5.png?raw=true">
</p>

## :wrench: Requirements
PHP 8.0 or higher and `php-gd` are required for this script to work.  
You can install `php-gd` with:  
```
sudo apt install php-gd
```
In CLI mode the images are saved in the directory `images` next to the script. It will be created automatically.

## :computer: Platform
You can either use this script via CLI or in the Browser.  
In the browser some values are capped, to prevent too big images.  

- **CLI:** The image is saved as a PNG file in the directory `images`.
- **Browser:** The image is returned as a base64 string in a JSON output, together with a filename. The base64 string can be used directly as image source:

```json
{"filename":"noise_hex-336699-t50-tS7-mu1.5-st5_....png","base64":"data:image\/png;base64,iVBORw0KGgo..."}
```

### :rotating_light: Exit codes (CLI)
- `0`: Everything is ok.
- `1`: The directory `images` could not be created.
- `2`: The image could not be saved.
- `3`: The image could not be created, because it is too big.

### :clipboard: Parameters
$`php noise.php --help` and $`php noise.php -h`, and `./noise.php?help` in the browser will show all possible parameters.  
All parameters are optional. A script call in the browser requires passing parameters via GET.

```
-h, --help
	Shows this help text and exits the script.
--hex <value>
	Color HEX Code
	Possible values: #000000-#FFFFFF
	The leading hash (#) is optional. In CLI it has to be quoted, in a browser it has to be encoded as %23.
	If the parameter is provided, the -r -g -b parameters will be ignored.
	If the Hex-Code is invalid, a random color will be generated.
-r <value>, -g <value>, -b <value>
	Red, green, blue
	Possible values: 0-255
	If one of the parameters is invalid or not provided, it will be generated randomly.
	If the --hex parameter is provided, all three of these parameters will be ignored.
--tiles <value>
	Number of tiles per row and column.
	The image is square, therefore it has $tiles x $tiles tiles.
	Default: 50
	In CLI this value isn't capped. Outside of the CLI it's capped to 50.
--tileSize <value>
	Width and height of one tile in pixels.
	Default: 7
	In CLI this value isn't capped. Outside of the CLI it's capped to 20.
--multi <value>
	Factor which increases or decreases the brightness spacing between the colors.
	Allowed values are floating point numbers with one decimal place from 0.1 to 20. Higher values are capped to 20.
	More decimal places are rounded. The decimal separator can be a point or a comma.
	Default: 1.5
--steps <value>
	Increases or decreases the number of possible colors above and below the reference color.
	Default: 5
	In CLI this value isn't capped. Outside of the CLI it's capped to 50.
```

## :bookmark_tabs: Examples
For several examples, see the [README.md](https://github.com/RundesBalli/php-noise/blob/master/examples/README.md) in the examples directory.
