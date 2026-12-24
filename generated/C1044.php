<?php
namespace AstroPHP\Internal\Generated;
final class C1044 {
public static function f1044($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
do {
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 28; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$l5 = (($l4 < $l2)) ? $l4 : $l2;
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$l7 = ($l6 + 8) & 0xFFFFFFFF;
$l8 = $l3;
$l9 = 1;
$l2 = $l3;
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l6;
$l11 = $l2;
$l2 = $l9;
$l6 = $l7;
do {
$l8 = $l8;
$t13 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l7 === 0);
if ($t14) { break 1; }
do {
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = ($l7 - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l7 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C1028::f1028($l0, $l8);
break 2;
} while (false);
$t18 = $l0 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l8; $t20 = ((unpack('V', $__astroPHP_M, $t18)[1]) + $l7) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
do {
$t21 = $l11 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l7 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l7 === 0);
if ($t22) { break 1; }
do {
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = ($l7 - (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF;
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l7 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C1028::f1028($l0, ($l11 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t26 = $l0 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l11 + 4; $t28 = ((unpack('V', $__astroPHP_M, $t26)[1]) + $l7) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
C1031::f1031($l0, $l10);
$l7 = ($l6 + 8) & 0xFFFFFFFF;
$l11 = ($l8 + 32) & 0xFFFFFFFF;
$l8 = $l11;
$l9 = ($l2 + 1) & 0xFFFFFFFF;
$l10 = (int)(($l2 < $l5));
$l2 = ($l10) ? $l11 : 0;
$l6 = $l6;
$t29 = $l10;
if ($t29) { continue 1; }
break;
}
} while (false);
do {
$t30 = ($l4 === 0);
if ($t30) { break 1; }
$l6 = ($l3 + (($l4 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t31 = ($l2 === 0);
if ($t31) { break 1; }
do {
$t32 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l11 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l11 === 0);
if ($t33) { break 1; }
do {
$t34 = $l0 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l11 = ($l11 - (unpack('V', $__astroPHP_M, $t34)[1])) & 0xFFFFFFFF;
$t35 = $l0 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l11 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t37 = $l0 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l2; $t39 = ((unpack('V', $__astroPHP_M, $t37)[1]) + $l11) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
do {
$l2 = ($l6 + 4294967268) & 0xFFFFFFFF;
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l6 === 0);
if ($t41) { break 1; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l6 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l6) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
do {
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l2 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l2 === 0);
if ($t49) { break 1; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l2 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 4; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l2) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
return;
} while (false);
C1902::f1902(1110796);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
