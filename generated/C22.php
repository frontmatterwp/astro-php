<?php
namespace AstroPHP\Internal\Generated;
final class C22 {
public static function f22($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF;
$l3 = __mul32($l3, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C10::f10($l0, $l4);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l3 = $l5;
$t3 = $l5;
if ($t3) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
$t4 = $l1 + 32; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 3; } else { break 4; }
} while (false);
$t6 = $l1 + 36; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
C1615::f1615($l2, ($l6 + 8) & 0xFFFFFFFF);
do {
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$l3 = ($l4 << (5 & 31)) & 0xFFFFFFFF;
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = ((unpack('V', $__astroPHP_M, $t9)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C14::f14($l0, ($l4 + 4294967288) & 0xFFFFFFFF);
C47::f47($l0, $l4);
$l5 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t10 = $l5;
if ($t10) { continue 1; }
break;
}
} while (false);
$t11 = $l6 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l4 === 0);
if ($t12) { break 3; }
C47::f47($l0, ($l4 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = $l1 + 36; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
C46::f46($l0, unpack('V', $__astroPHP_M, $t13)[1]);
break 2;
} while (false);
$t14 = $l1 + 36; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
C47::f47($l0, ($l4 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l4 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t15 = $l1 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l4 === 0);
if ($t16) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
