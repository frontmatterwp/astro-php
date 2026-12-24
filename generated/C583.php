<?php
namespace AstroPHP\Internal\Generated;
final class C583 {
public static function f583($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$l2 = 14;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = (($l0 & 255) + 4294967202) & 0xFFFFFFFF;
if ($t2 === 0) { break 17; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 1; } elseif ($t2 === 6) { break 1; } elseif ($t2 === 7) { break 1; } elseif ($t2 === 8) { break 1; } elseif ($t2 === 9) { break 4; } elseif ($t2 === 10) { break 1; } elseif ($t2 === 11) { break 1; } elseif ($t2 === 12) { break 1; } elseif ($t2 === 13) { break 1; } elseif ($t2 === 14) { break 1; } elseif ($t2 === 15) { break 1; } elseif ($t2 === 16) { break 1; } elseif ($t2 === 17) { break 1; } elseif ($t2 === 18) { break 1; } elseif ($t2 === 19) { break 1; } elseif ($t2 === 20) { break 5; } elseif ($t2 === 21) { break 1; } elseif ($t2 === 22) { break 1; } elseif ($t2 === 23) { break 1; } elseif ($t2 === 24) { break 6; } elseif ($t2 === 25) { break 1; } elseif ($t2 === 26) { break 1; } elseif ($t2 === 27) { break 7; } elseif ($t2 === 28) { break 8; } elseif ($t2 === 29) { break 1; } elseif ($t2 === 30) { break 1; } elseif ($t2 === 31) { break 9; } elseif ($t2 === 32) { break 1; } elseif ($t2 === 33) { break 1; } elseif ($t2 === 34) { break 10; } elseif ($t2 === 35) { break 1; } elseif ($t2 === 36) { break 1; } elseif ($t2 === 37) { break 1; } elseif ($t2 === 38) { break 1; } elseif ($t2 === 39) { break 1; } elseif ($t2 === 40) { break 1; } elseif ($t2 === 41) { break 1; } elseif ($t2 === 42) { break 11; } elseif ($t2 === 43) { break 1; } elseif ($t2 === 44) { break 1; } elseif ($t2 === 45) { break 12; } elseif ($t2 === 46) { break 13; } elseif ($t2 === 47) { break 1; } elseif ($t2 === 48) { break 14; } elseif ($t2 === 49) { break 1; } elseif ($t2 === 50) { break 1; } elseif ($t2 === 51) { break 15; } elseif ($t2 === 52) { break 16; } else { break 1; }
} while (false);
$t3 = $l1 + 12; $t4 = 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 8; $t6 = ($l1 + 7) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C1871::f1871(1049440, ($l1 + 8) & 0xFFFFFFFF, 1094448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 12;
break 15;
} while (false);
$l2 = 11;
break 14;
} while (false);
$l2 = 0;
break 13;
} while (false);
$l2 = 2;
break 12;
} while (false);
$l2 = 5;
break 11;
} while (false);
$l2 = 13;
break 10;
} while (false);
$l2 = 10;
break 9;
} while (false);
$l2 = 1;
break 8;
} while (false);
$l2 = 15;
break 7;
} while (false);
$l2 = 7;
break 6;
} while (false);
$l2 = 9;
break 5;
} while (false);
$l2 = 8;
break 4;
} while (false);
$l2 = 4;
break 3;
} while (false);
$l2 = 6;
break 2;
} while (false);
$l2 = 3;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
