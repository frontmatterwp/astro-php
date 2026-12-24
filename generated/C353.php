<?php
namespace AstroPHP\Internal\Generated;
final class C353 {
public static function f353($l0) {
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
$t2 = ($l3 + 4294967291) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 4; }
} while (false);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (($l2 + 4) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l0 = (((unpack('V', $__astroPHP_M, $t3)[1]) ^ 1920300133) | ((ord($__astroPHP_M[$t4])) ^ 110)) ? 4 : 28;
break 3;
} while (false);
do {
$t5 = C1937::f1937($l2, 1079439, $l3);
$t6 = $t5;
if ($t6) { break 1; }
$l0 = 66;
break 3;
} while (false);
$l0 = 4;
$t7 = ($l3 !== 7);
if ($t7) { break 2; }
} while (false);
$t8 = C1937::f1937($l2, 1079445, $l3);
$l0 = ($t8) ? 4 : 65;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
