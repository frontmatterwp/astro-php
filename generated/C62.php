<?php
namespace AstroPHP\Internal\Generated;
final class C62 {
public static function f62($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
C89::f89($l2, ($l2 + 24) & 0xFFFFFFFF, unpack('P', $__astroPHP_M, $t2)[1]);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C111::f111(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
break 3;
} while (false);
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
C88::f88(($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, unpack('P', $__astroPHP_M, $t6)[1]);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
C111::f111(unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
break 2;
} while (false);
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l3 = unpack('e', $__astroPHP_M, $t10)[1];
$t11 = __ltu64(-9007199254740993, ((unpack('q', pack('e', $l3))[1]) << (1 & 63)));
if ($t11) { break 1; }
C92::f92(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l3);
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
C111::f111(unpack('V', $__astroPHP_M, $t12)[1], unpack('V', $__astroPHP_M, $t13)[1], unpack('V', $__astroPHP_M, $t14)[1]);
break 2;
} while (false);
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C111::f111(unpack('V', $__astroPHP_M, $t15)[1], 1048623, 4);
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
