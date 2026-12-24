<?php
namespace AstroPHP\Internal\Generated;
final class C340 {
public static function f340($l0) {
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
$t2 = ($l3 + 4294967292) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 2; } else { break 4; }
} while (false);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = (((unpack('V', $__astroPHP_M, $t3)[1]) === 1801545074)) ? 6 : 4;
break 3;
} while (false);
do {
$t4 = C1937::f1937($l2, 1079288, $l3);
$t5 = $t4;
if ($t5) { break 1; }
$l0 = 54;
break 3;
} while (false);
$l0 = 4;
$t6 = ($l3 !== 5);
if ($t6) { break 2; }
} while (false);
$t7 = C1937::f1937($l2, 1079294, $l3);
$l0 = ($t7) ? 4 : 78;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
