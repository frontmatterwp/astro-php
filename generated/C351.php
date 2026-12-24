<?php
namespace AstroPHP\Internal\Generated;
final class C351 {
public static function f351($l0) {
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
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 5; } elseif ($t2 === 6) { break 4; } else { break 5; }
} while (false);
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l0 = (((ord($__astroPHP_M[$t3])) === 102)) ? 43 : 4;
break 4;
} while (false);
do {
$t4 = C1937::f1937($l2, 1079412, $l3);
$t5 = $t4;
if ($t5) { break 1; }
$l0 = 68;
break 4;
} while (false);
$l0 = 4;
$t6 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 3; } elseif ($t6 === 3) { break 3; } elseif ($t6 === 4) { break 3; } elseif ($t6 === 5) { break 2; } else { break 3; }
} while (false);
do {
$t7 = C1937::f1937($l2, 1079417, $l3);
$t8 = $t7;
if ($t8) { break 1; }
$l0 = 64;
break 3;
} while (false);
$l0 = 4;
$t9 = ($l3 !== 7);
if ($t9) { break 2; }
} while (false);
$t10 = C1937::f1937($l2, 1079419, $l3);
$l0 = ($t10) ? 4 : 79;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
