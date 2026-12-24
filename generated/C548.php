<?php
namespace AstroPHP\Internal\Generated;
final class C548 {
public static function f548($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
C496::f496(($l2 + 12) & 0xFFFFFFFF, $l1);
C558::f558(($l2 + 28) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 9);
if ($t2) { break 1; }
C138::f138($l1);
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1621::f1621($l2, unpack('V', $__astroPHP_M, $t3)[1]);
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l3 = ord($__astroPHP_M[$t4]);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
break 2;
} while (false);
$l3 = 17;
$t6 = C544::f544($l1, ($l4 & 0xFFFFFFFF), 1, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l1 = $t6;
} while (false);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
