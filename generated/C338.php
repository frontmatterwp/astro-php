<?php
namespace AstroPHP\Internal\Generated;
final class C338 {
public static function f338($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = ($l0 + 176) & 0xFFFFFFFF;
$l3 = ($l0 + 64) & 0xFFFFFFFF;
$l4 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t1 = $l1 + 12; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
$t3 = $l0 + 60; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) >= $l5);
if ($t4) { break 1; }
do {
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 === $l6);
if ($t6) { break 1; }
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$t7 = (($l5 + $l7) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = $l8 + 1097088; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ord($__astroPHP_M[$t8]);
if ($t9) { break 2; }
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l8;
$t10 = ((($l5 + $l8) & 0xFFFFFFFF) === $l6);
if ($t10) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l7;
$l7 = $l8;
break 3;
} while (false);
$t11 = $l0 + 56; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 64; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 24; $t16 = 1099511627776; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$l8 = ($l6 - $l5) & 0xFFFFFFFF;
$t17 = $l1 + 20; $t18 = $l8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 16; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C304::f304(($l0 + 176) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l5, $l8);
break 5;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l7;
$l7 = ($l5 + $l8) & 0xFFFFFFFF;
$t21 = $l7; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l6 = ord($__astroPHP_M[$t21]);
$t22 = $l6 + 1097088; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ord($__astroPHP_M[$t22]);
if ($t23) { break 2; }
$t24 = (($l7 + 1) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l6 = ord($__astroPHP_M[$t24]);
$t25 = $l6 + 1097088; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 5; }
$t27 = (($l7 + 2) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l6 = ord($__astroPHP_M[$t27]);
$t28 = $l6 + 1097088; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ord($__astroPHP_M[$t28]);
if ($t29) { break 4; }
$t30 = (($l7 + 3) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l7 = ord($__astroPHP_M[$t30]);
$t31 = $l7 + 1097088; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ord($__astroPHP_M[$t31]);
if ($t32) { break 3; }
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l7 = $l8;
$t33 = ($l8 !== 32);
if ($t33) { continue 1; }
break;
}
$l5 = $l9;
continue 6;
} while (false);
$l9 = $l8;
$l7 = $l6;
break 4;
} while (false);
$l9 = ($l8 + 3) & 0xFFFFFFFF;
$l7 = $l7;
break 3;
} while (false);
$l9 = ($l8 + 2) & 0xFFFFFFFF;
$l7 = $l6;
break 2;
} while (false);
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = $l6;
} while (false);
$t34 = $l1 + 12; $t35 = ($l5 + $l9) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
do {
$t36 = ($l7 !== 226);
if ($t36) { break 1; }
$t37 = $l1 + 28; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 24; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 20; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 16; $t44 = ($l1 + 12) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = C305::f305(($l1 + 16) & 0xFFFFFFFF);
$t46 = ($t45 === 0);
if ($t46) { break 3; }
$t47 = $l1 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = ((unpack('V', $__astroPHP_M, $t47)[1]) + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t48 = $l0 + 52; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l7 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l0 + 64; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l8 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l0 + 48; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l6 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 24; $t53 = 1099511627776; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 20; $t55 = ($l6 - $l5) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 16; $t57 = $l8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C304::f304(($l0 + 176) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l5, ($l7 - $l5) & 0xFFFFFFFF);
$t58 = $l1 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l1 + 12; $t60 = ((unpack('V', $__astroPHP_M, $t58)[1]) + 1) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
$t61 = $l1 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l0 + 56; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = (($l0 + 73) & 0xFFFFFFFF); $t65 = 1; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
