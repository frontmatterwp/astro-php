<?php
namespace AstroPHP\Internal\Generated;
final class C728 {
public static function f728($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
C593::f593(($l6 + 16) & 0xFFFFFFFF, $l1, 6);
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 25);
if ($t1) { break 1; }
$t2 = $l6 + 44; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = C1583::f1583(ord($__astroPHP_M[$t2]));
$l7 = $t3;
$t4 = $l6 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l6 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
do {
$t6 = $l7;
if ($t6) { break 1; }
$t7 = C753::f753($l9, $l8);
$l8 = $t7;
$t8 = $l1 + 328; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
$l10 = $l9;
$l11 = $l8;
$l7 = $l9;
$l8 = $l8;
$t9 = $l1 + 320; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l9 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 3; }
break 2;
} while (false);
$t11 = C754::f754($l9, $l8);
$l8 = $t11;
$t12 = $l1 + 328; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$l10 = $l9;
$l11 = $l8;
$l7 = $l9;
$l8 = $l8;
$t13 = $l1 + 320; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l9 !== (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 2; }
} while (false);
C201::f201(($l1 + 320) & 0xFFFFFFFF);
$l7 = $l10;
$l8 = $l11;
} while (false);
$t15 = $l1 + 324; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = $l7;
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 328; $t19 = ($l7 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
do {
do {
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l10 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l10 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l8 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l9 >= 32);
if ($t23) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l9 = (($l9 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t24 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l9 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l8 + 16; $t27 = $l9; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l7 = $l9;
} while (false);
$l8 = $l7;
$l7 = $l8;
do {
$t28 = $l8;
if ($t28) { break 1; }
$t29 = C1786::f1786($l10, 4, 32);
$l7 = $t29;
} while (false);
do {
$l7 = $l7;
$t30 = ($l7 === 0);
if ($t30) { break 1; }
$t31 = $l6 + 40; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l7 + 24; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l6 + 32; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l7 + 16; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l6 + 24; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l6 + 16; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
C725::f725(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7, $l5);
$t43 = $l6 + 8; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l7 = ord($__astroPHP_M[$t43]);
$t44 = $l6 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 4; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l7; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
