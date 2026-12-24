<?php
namespace AstroPHP\Internal\Generated;
final class C28 {
public static function f28($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 3);
if ($t2) { break 1; }
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C41::f41(unpack('V', $__astroPHP_M, $t3)[1]);
} while (false);
do {
$t4 = $l3 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t6 = $l2 + 28; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t8 = $l2 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C11::f11($l0, $l5);
$l6 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t9 = $l6;
if ($t9) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
do {
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$l7 = ($l4 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l5;
$l6 = $l6;
$t13 = $l6 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
do {
do {
$t14 = $l6; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) !== 1);
if ($t15) { break 1; }
C10::f10($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = $l5 + 16; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l6 = ord($__astroPHP_M[$t16]);
$t17 = ($l6 === 255);
if ($t17) { break 1; }
do {
do {
do {
$t18 = $l6;
if ($t18 === 0) { break 4; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } elseif ($t18 === 3) { break 3; } else { break 4; }
} while (false);
$t19 = $l5 + 20; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ((ord($__astroPHP_M[$t20])) === 64);
if ($t21) { break 3; }
C10::f10($l0, ($l5 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t22 = $l5 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
C28::f28($l0, unpack('V', $__astroPHP_M, $t22)[1]);
break 2;
} while (false);
$t23 = $l5 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t23)[1]) + 20) & 0xFFFFFFFF);
$t24 = $l2 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l5 === 0);
if ($t25) { break 1; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l6 = unpack('V', $__astroPHP_M, $t26)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
C27::f27($l0, $l6);
$l3 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l3;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t27 = $l3;
if ($t27) { continue 1; }
break;
}
} while (false);
$l5 = ($l4 + ((($l4 === $l7)) ? 0 : 8)) & 0xFFFFFFFF;
$l6 = $l4;
$t28 = ($l4 !== $l7);
if ($t28) { continue 1; }
break;
}
} while (false);
C1615::f1615($l2, ($l1 + 12) & 0xFFFFFFFF);
do {
$t29 = $l2 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l4 === 0);
if ($t30) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t31 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C27::f27($l0, $l5);
$l6 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t32 = $l6;
if ($t32) { continue 1; }
break;
}
} while (false);
do {
$t33 = $l1 + 28; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l4 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l4 === 0);
if ($t34) { break 1; }
$t35 = $l4 + 8; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) !== 3);
if ($t36) { break 1; }
$t37 = $l4 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
C41::f41(unpack('V', $__astroPHP_M, $t37)[1]);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
