<?php
namespace AstroPHP\Internal\Generated;
final class C965 {
public static function f965($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
do {
$t0 = ($l2 >= 2);
if ($t0) { break 1; }
$l4 = 1;
$l5 = 0;
break 2;
} while (false);
$l6 = 1;
$l7 = 0;
$l8 = 1;
$l9 = 1;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
$l11 = $l8;
$l8 = $l6;
$l7 = $l7;
$l10 = $l10;
$l6 = ($l7 + $l10) & 0xFFFFFFFF;
$t1 = ($l6 >= $l2);
if ($t1) { break 2; }
$t2 = (($l1 + $l8) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l8 = ord($__astroPHP_M[$t2]);
$t3 = (($l1 + $l6) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
do {
do {
do {
$t4 = ($l3 === 0);
if ($t4) { break 1; }
$l8 = $l8 & 255;
$l6 = $l6 & 255;
$t5 = ($l8 <= $l6);
if ($t5) { break 2; }
$l6 = 0;
break 3;
} while (false);
do {
$l8 = $l8 & 255;
$l6 = $l6 & 255;
$t6 = ($l8 >= $l6);
if ($t6) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l6 = (($l8 > $l6)) ? 1 : 2;
break 2;
} while (false);
$l6 = (($l8 < $l6)) ? 1 : 2;
} while (false);
do {
do {
do {
do {
do {
$t7 = $l6;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 3; } else { break 1; }
} while (false);
$l6 = 0;
$l8 = ($l9 + 1) & 0xFFFFFFFF;
$l10 = 1;
$l9 = $l9;
break 4;
} while (false);
$l6 = 0;
$l9 = ((($l10 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l8 = $l9;
$l10 = ($l9 - $l7) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l6 === $l11));
$l6 = ($l8) ? 0 : $l6;
$l8 = ((($l8) ? $l11 : 0) + $l9) & 0xFFFFFFFF;
$l10 = $l11;
} while (false);
$l9 = $l7;
} while (false);
$l10 = $l10;
$l4 = $l10;
$l9 = $l9;
$l5 = $l9;
$l11 = $l8;
$l12 = $l6;
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$l6 = $l13;
$l7 = $l9;
$l8 = $l10;
$l9 = $l11;
$l10 = $l12;
$t8 = ($l13 >= $l2);
if ($t8) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l6, $l2, 1104956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 4; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
