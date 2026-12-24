<?php
namespace AstroPHP\Internal\Generated;
final class C1078 {
public static function f1078($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l3 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 8; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l3) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
do {
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l3 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t21 = $l0 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 12; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + $l3) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
do {
$t24 = $l1 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l3 === 0);
if ($t25) { break 1; }
do {
$t26 = $l0 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF;
$t27 = $l0 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l3 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
C1028::f1028($l0, ($l1 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t29 = $l0 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 16; $t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) + $l3) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
do {
$t32 = $l1 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l3 === 0);
if ($t33) { break 1; }
$l3 = __mul32($l3, 52);
$t34 = $l1 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l4 = unpack('V', $__astroPHP_M, $t34)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1035::f1035($l0, $l4);
$l5 = ($l3 + 4294967244) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 52) & 0xFFFFFFFF;
$t35 = $l5;
if ($t35) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
do {
$t36 = $l2 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l3 === 0);
if ($t37) { break 1; }
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t38 = $l2 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1036::f1036($l0, $l4);
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t39 = $l5;
if ($t39) { continue 1; }
break;
}
} while (false);
do {
$t40 = $l1 + 20; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l3 === 0);
if ($t41) { break 1; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l3 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, ($l1 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 20; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
do {
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l3 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l3 === 0);
if ($t49) { break 1; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l3 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 4; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l3) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
