<?php
namespace AstroPHP\Internal\Generated;
final class C46 {
public static function f46($l0, $l1) {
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
$l8 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l1;
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = ($l1 + (((unpack('V', $__astroPHP_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = $l1;
$l6 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l6;
$l6 = ($l1 + 8) & 0xFFFFFFFF;
$t2 = $l5;
$l5 = ((int)(($l1 === 0))) | ((int)(($l1 === $l4)));
$l7 = ($l5) ? $t2 : $l6;
$l8 = 0;
do {
$t3 = $l5;
if ($t3) { break 1; }
$l5 = $l7;
$l6 = $l6;
$l8 = $l1;
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 255);
if ($t5) { continue 2; }
} while (false);
do {
do {
do {
$l1 = $l8;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$l5 = $l7;
$l6 = $l7;
do {
do {
do {
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ord($__astroPHP_M[$t7]);
if ($t8 === 0) { continue 7; } elseif ($t8 === 1) { break 1; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 3; } else { continue 7; }
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
do {
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = ((unpack('V', $__astroPHP_M, $t12)[1]) + 8) & 0xFFFFFFFF;
$l5 = ($l5 << (5 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C14::f14($l0, $l1);
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l5 = $l6;
$t13 = $l6;
if ($t13) { continue 1; }
break;
}
} while (false);
$l5 = $l7;
$l6 = $l7;
$t14 = $l8 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l1 === 0);
if ($t15) { continue 6; }
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C46::f46($l0, unpack('V', $__astroPHP_M, $t16)[1]);
break 3;
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l1 === 0);
if ($t19) { break 1; }
do {
do {
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l5 = ord($__astroPHP_M[$t20]);
$t21 = ($l5 === 2);
if ($t21) { break 1; }
do {
$t22 = $l5;
if ($t22 === 0) { break 4; } elseif ($t22 === 1) { break 1; } elseif ($t22 === 2) { break 6; } elseif ($t22 === 3) { break 3; } else { break 4; }
} while (false);
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
do {
$t24 = $l2 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l1 === 0);
if ($t25) { break 1; }
$l5 = ($l1 << (5 & 31)) & 0xFFFFFFFF;
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = ((unpack('V', $__astroPHP_M, $t26)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C14::f14($l0, ($l1 + 4294967288) & 0xFFFFFFFF);
C47::f47($l0, $l1);
$l6 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l5 = $l6;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$t27 = $l6;
if ($t27) { continue 1; }
break;
}
} while (false);
$t28 = $l7 + 24; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l1 === 0);
if ($t29) { break 3; }
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t30 = $l1 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
continue 6;
} while (false);
$t31 = $l1 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l5 = $l7;
$l6 = $l7;
continue 2;
} while (false);
break;
}
break;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
