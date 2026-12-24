<?php
namespace AstroPHP\Internal\Generated;
final class C779 {
public static function f779($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l10 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l10; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C184::f184(($l2 + 8) & 0xFFFFFFFF, $l1);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l5 = ord($__astroPHP_M[$t15]);
do {
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 133);
if ($t17) { break 1; }
C149::f149($l1, 133);
} while (false);
$t18 = $l1 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l10 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 288; $t26 = $l10; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
do {
do {
do {
$t27 = $l1 + 358; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) === 1);
if ($t28) { break 1; }
$l5 = $l5;
$l1 = $l4;
break 2;
} while (false);
$t29 = $l1 + 548; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
do {
do {
$t30 = $l1 + 544; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l7 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l7 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l8 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l8 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l9 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l9 >= 20);
if ($t33) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t34 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l9 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
$t36 = $l8 + 16; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l1 = $l9;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t38 = $l8;
if ($t38) { break 1; }
$t39 = C1786::f1786($l7, 4, 20);
$l1 = $t39;
} while (false);
$l1 = $l1;
$t40 = ($l1 === 0);
if ($t40) { break 2; }
$t41 = $l1 + 16; $t42 = 4294967295; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 12; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 8; $t46 = $l5; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l1 + 4; $t48 = $l6; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; $t50 = $l3; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l5 = 34;
$l1 = $l1;
} while (false);
$t51 = $l0; $t52 = $l5; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l0 + 4; $t54 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
