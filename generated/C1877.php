<?php
namespace AstroPHP\Internal\Generated;
final class C1877 {
public static function f1877($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
$l2 = $l0 >> (8 & 31);
$t0 = ($l2 + 4294967274) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 5; } elseif ($t0 === 2) { break 5; } elseif ($t0 === 3) { break 5; } elseif ($t0 === 4) { break 5; } elseif ($t0 === 5) { break 5; } elseif ($t0 === 6) { break 5; } elseif ($t0 === 7) { break 5; } elseif ($t0 === 8) { break 5; } elseif ($t0 === 9) { break 5; } elseif ($t0 === 10) { break 4; } elseif ($t0 === 11) { break 5; } elseif ($t0 === 12) { break 5; } elseif ($t0 === 13) { break 5; } elseif ($t0 === 14) { break 5; } elseif ($t0 === 15) { break 5; } elseif ($t0 === 16) { break 5; } elseif ($t0 === 17) { break 5; } elseif ($t0 === 18) { break 5; } elseif ($t0 === 19) { break 5; } elseif ($t0 === 20) { break 5; } elseif ($t0 === 21) { break 5; } elseif ($t0 === 22) { break 5; } elseif ($t0 === 23) { break 5; } elseif ($t0 === 24) { break 5; } elseif ($t0 === 25) { break 5; } elseif ($t0 === 26) { break 2; } else { break 3; }
} while (false);
$l1 = (int)(($l0 === 5760));
break 4;
} while (false);
$l1 = (int)(($l0 === 12288));
break 3;
} while (false);
$t1 = $l2;
if ($t1) { break 2; }
$t2 = ($l0 & 255) + 1151721; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l1 = ord($__astroPHP_M[$t2]);
break 2;
} while (false);
$t3 = ($l0 & 255) + 1151721; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l1 = ((ord($__astroPHP_M[$t3])) & 2) >> (1 & 31);
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
