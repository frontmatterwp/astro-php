<?php
namespace AstroPHP\Internal\Generated;
final class C1733 {
public static function f1733($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
do {
$t0 = ($l0 + 4294967286) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 1; } elseif ($t0 === 3) { break 2; } else { break 1; }
} while (false);
$l1 = (int)((($l0 & 2097150) === 8232));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
