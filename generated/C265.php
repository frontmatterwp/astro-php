<?php
namespace AstroPHP\Internal\Generated;
final class C265 {
public static function f265($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
C1762::f1762($l0, ((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l5 = ($l2 + 16) & 0xFFFFFFFF;
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l5; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l1; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l9 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; $t9 = $l9; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 48; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l2 + 56; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 40; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 48; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 32; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 40; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 24; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 32; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l1 + 16; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l2 + 24; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
do {
do {
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = unpack('V', $__astroPHP_M, $t25)[1];
$l1 = ($l9 & 0xFFFFFFFF);
$t26 = ($l6 !== $l1);
if ($t26) { break 1; }
$l1 = $l3;
break 2;
} while (false);
do {
do {
$l7 = (($l6 - $l1) & 0xFFFFFFFF) & 3;
$t27 = $l7;
if ($t27) { break 1; }
break 2;
} while (false);
$l8 = ($l3 + $l7) & 0xFFFFFFFF;
$l7 = $l7;
$l1 = ((((__mul32($l1, 24)) + (($l2 + 8) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = ($l4 + (__mul32($l3, 24))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t28 = $l1; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l9 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 8; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l10 = unpack('P', $__astroPHP_M, $t29)[1];
$l3 = $l3;
$t30 = $l1 + 16; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l3 + 16; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l3 + 8; $t34 = $l10; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l3; $t36 = $l9; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l4;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t37 = $l4;
if ($t37) { continue 1; }
break;
}
$l1 = $l8;
} while (false);
$t38 = $l2 + 8; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l1 = $l1;
} while (false);
$t40 = $l0 + 8; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
do {
$t42 = $l2 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l2 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l7 === $l3);
if ($t44) { break 1; }
$l1 = ($l5 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$l3 = ($l7 - $l3) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
do {
$l1 = $l1;
$t45 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ((unpack('V', $__astroPHP_M, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
C132::f132($l1);
C106::f106($l1);
} while (false);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l7;
$t47 = $l7;
if ($t47) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
