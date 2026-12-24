<?php
namespace AstroPHP\Internal\Generated;
final class C995 {
public static function f995($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
do {
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 1);
if ($t5) { break 1; }
$l3 = 0;
$l4 = 4;
break 2;
} while (false);
$l3 = 1;
$l4 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
$l5 = $l4;
$l6 = $l3;
do {
do {
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
break 2;
} while (false);
do {
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 1);
if ($t11) { break 1; }
$l3 = 0;
$l1 = 4;
break 2;
} while (false);
$l3 = 1;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l1;
$t12 = $l2 + 8; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l8 = $l3;
$l9 = (($l6 < $l8)) ? $l6 : $l8;
$l10 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$l11 = ($l5 + $l10) & 0xFFFFFFFF;
$t14 = $l2 + 12; $t15 = $l11; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
do {
do {
do {
$t16 = C1849::f1849(($l2 + 8) & 0xFFFFFFFF);
$l1 = $t16;
$l1 = (($l1 < $l9)) ? $l1 : $l9;
$t17 = ($l1 === 0);
if ($t17) { break 1; }
$l3 = 0;
$l4 = 0;
do {
do {
$t18 = ($l1 === 1);
if ($t18) { break 1; }
$l12 = $l1 & 1;
$l13 = $l1 & 4294967294;
$l3 = $l7;
$l1 = $l5;
$l4 = 0;
$l14 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l15 = unpack('V', $__astroPHP_M, $t19)[1];
$l3 = $l3;
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l16 = unpack('V', $__astroPHP_M, $t20)[1];
$l17 = ($l15 - $l16) & 0xFFFFFFFF;
$l4 = $l4;
$t21 = $l1; $t22 = ($l17 - $l4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l18 = ($l1 + 4) & 0xFFFFFFFF;
$t23 = $l18; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l18;
$l18 = unpack('V', $__astroPHP_M, $t23)[1];
$t25 = (($l3 + 4) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l19 = unpack('V', $__astroPHP_M, $t25)[1];
$l20 = ($l18 - $l19) & 0xFFFFFFFF;
$l4 = ((int)(($l15 < $l16))) | ((int)(($l17 < $l4)));
$t26 = $t24; $t27 = ($l20 - $l4) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l16 = ((int)(($l18 < $l19))) | ((int)(($l20 < $l4)));
$l4 = $l16;
$l15 = ($l14 + 2) & 0xFFFFFFFF;
$l14 = $l15;
$t28 = ($l13 !== $l15);
if ($t28) { continue 1; }
break;
}
$l3 = $l16;
$l4 = $l15;
$l1 = $l16;
$t29 = ($l12 === 0);
if ($t29) { break 2; }
} while (false);
$l1 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l4 = ($l5 + $l1) & 0xFFFFFFFF;
$t30 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l4;
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
$t32 = (($l7 + $l1) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$l14 = ($l4 - $l1) & 0xFFFFFFFF;
$l3 = $l3;
$t33 = $t31; $t34 = ($l14 - $l3) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l1 = ((int)(($l4 < $l1))) | ((int)(($l14 < $l3)));
} while (false);
$t35 = ($l1 === 0);
if ($t35) { break 1; }
$t36 = ($l6 <= $l8);
if ($t36) { break 2; }
$l3 = ((($l6 << (2 & 31)) & 0xFFFFFFFF) - (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
$l1 = $l1;
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1; $t39 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3;
if ($t40) { break 2; }
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t41 = ($l4 === 0);
if ($t41) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = ($l8 <= $l6);
if ($t42) { break 2; }
$l1 = ((($l8 << (2 & 31)) & 0xFFFFFFFF) - (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l7 + $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l3 = $l3;
$t43 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = unpack('V', $__astroPHP_M, $t43)[1];
if ($t44) { break 2; }
$l4 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t45 = ($l4 === 0);
if ($t45) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C984::f984($l0);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
