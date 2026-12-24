<?php
namespace AstroPHP\Internal\Generated;
final class C36 {
public static function f36($l0, $l1) {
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
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 255);
if ($t1) { break 1; }
do {
do {
do {
do {
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ord($__astroPHP_M[$t2]);
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 3; } else { break 4; }
} while (false);
$t4 = $l1 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$l5 = ($l4 << (5 & 31)) & 0xFFFFFFFF;
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = ((unpack('V', $__astroPHP_M, $t7)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l4 = $l4;
C14::f14($l0, ($l4 + 4294967284) & 0xFFFFFFFF);
do {
do {
do {
do {
$t8 = (($l4 + 4294967292) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ord($__astroPHP_M[$t8]);
if ($t9 === 0) { break 4; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 2; } elseif ($t9 === 3) { break 3; } else { break 4; }
} while (false);
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
C45::f45($l0, unpack('V', $__astroPHP_M, $t10)[1]);
break 3;
} while (false);
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C46::f46($l0, unpack('V', $__astroPHP_M, $t11)[1]);
break 2;
} while (false);
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
C47::f47($l0, ($l6 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l6 + 16) & 0xFFFFFFFF);
} while (false);
$l6 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l5 = $l6;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t13 = $l6;
if ($t13) { continue 1; }
break;
}
} while (false);
$t14 = $l3 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l4 === 0);
if ($t15) { break 3; }
do {
do {
do {
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ord($__astroPHP_M[$t16]);
if ($t17 === 0) { break 6; } elseif ($t17 === 1) { break 1; } elseif ($t17 === 2) { break 2; } elseif ($t17 === 3) { break 3; } else { break 6; }
} while (false);
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
C45::f45($l0, unpack('V', $__astroPHP_M, $t18)[1]);
break 5;
} while (false);
$t19 = $l4 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
C46::f46($l0, unpack('V', $__astroPHP_M, $t19)[1]);
break 4;
} while (false);
$t20 = $l4 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
C47::f47($l0, ($l4 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l4 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t21 = $l1 + 20; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
C46::f46($l0, unpack('V', $__astroPHP_M, $t21)[1]);
break 2;
} while (false);
$t22 = $l1 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
C48::f48($l0, unpack('V', $__astroPHP_M, $t22)[1]);
} while (false);
$t23 = $l1 + 24; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l4 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l4 === 0);
if ($t24) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = $l1 + 32; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
C1615::f1615($l2, ((unpack('V', $__astroPHP_M, $t25)[1]) + 8) & 0xFFFFFFFF);
do {
$t26 = $l2 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l4 === 0);
if ($t27) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = unpack('V', $__astroPHP_M, $t28)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C13::f13($l0, $l5);
$l6 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t29 = $l6;
if ($t29) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
