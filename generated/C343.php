<?php
namespace AstroPHP\Internal\Generated;
final class C343 {
public static function f343($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$l0 = 4;
do {
do {
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 + 4294967293) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } else { break 4; }
} while (false);
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l0 = ($l2 + 2) & 0xFFFFFFFF;
$t4 = $l0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) ^ 29548) | ((ord($__astroPHP_M[$t4])) ^ 101)) & 65535;
if ($t5) { break 1; }
$l0 = 16;
break 4;
} while (false);
$t6 = $l2; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$t7 = $l0; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l0 = (((((ord($__astroPHP_M[$t6]) | (ord($__astroPHP_M[$t6 + 1]) << 8))) ^ 30062) | ((ord($__astroPHP_M[$t7])) ^ 109)) & 65535) ? 4 : 17;
break 3;
} while (false);
do {
$t8 = C1937::f1937($l2, 1079337, $l3);
$t9 = $t8;
if ($t9) { break 1; }
$l0 = 18;
break 3;
} while (false);
$l0 = 4;
$t10 = ($l3 !== 6);
if ($t10) { break 2; }
} while (false);
$t11 = C1937::f1937($l2, 1079342, $l3);
$l0 = ($t11) ? 4 : 19;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
