<?php
namespace AstroPHP\Internal\Generated;
final class C883 {
public static function f883($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t1 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = ($l4 === 160);
if ($t2) { break 4; }
} while (false);
C138::f138($l1);
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1609::f1609(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t3)[1]);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l3 = ord($__astroPHP_M[$t4]);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
break 7;
} while (false);
C535::f535(($l2 + 24) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 28; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) + 4294967264) & 0xFFFFFFFF;
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 5; } else { break 3; }
} while (false);
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l6 = unpack('P', $__astroPHP_M, $t9)[1];
$l4 = ($l6 & 0xFFFFFFFF);
do {
$t10 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t10) { break 1; }
$t11 = $l1 + 298; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (((ord($__astroPHP_M[$t11])) & 1) === 0);
if ($t12) { break 1; }
C150::f150($l1, $l4, ((__shru64($l6, 32)) & 0xFFFFFFFF));
} while (false);
$t13 = $l1 + 292; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 548; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 32; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l6 = unpack('P', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 40; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 296; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 288; $t21 = $l6; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$l3 = 1;
$t22 = C890::f890($l1, $l4, 0);
$l1 = $t22;
break 5;
} while (false);
C235::f235(($l2 + 32) & 0xFFFFFFFF, $l1);
do {
do {
$t23 = $l1 + 544; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l5 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l3 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l4 >= 32);
if ($t26) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l4 = (($l4 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t27 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l4 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l3 + 16; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l1 = $l4;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t31 = $l3;
if ($t31) { break 1; }
$t32 = C1786::f1786($l5, 4, 32);
$l1 = $t32;
} while (false);
$l1 = $l1;
$t33 = ($l1 === 0);
if ($t33) { break 5; }
$t34 = $l2 + 56; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 24; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l2 + 48; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 16; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l2 + 40; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 8; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l2 + 32; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l1; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$l3 = 0;
$l1 = $l1;
break 4;
} while (false);
C138::f138($l1);
$t46 = $l1 + 544; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
C1609::f1609(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t46)[1]);
$t47 = $l2 + 16; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l3 = ord($__astroPHP_M[$t47]);
$t48 = $l2 + 20; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
break 3;
} while (false);
$l3 = 2;
$l1 = $l4;
break 2;
} while (false);
$l3 = 3;
$l1 = $l4;
} while (false);
$t49 = $l0; $t50 = $l3; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l0 + 4; $t52 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
