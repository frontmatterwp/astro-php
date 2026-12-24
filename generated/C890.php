<?php
namespace AstroPHP\Internal\Generated;
final class C890 {
public static function f890($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 132);
if ($t1) { break 1; }
C451::f451(($l3 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = ord($__astroPHP_M[$t3]);
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
do {
$t5 = $l0 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 132);
if ($t6) { break 1; }
C149::f149($l0, 132);
} while (false);
$t7 = $l0 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l0);
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l10 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l3 + 24; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l0 + 288; $t15 = $l10; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$l2 = $l5;
$l4 = $l4;
break 2;
} while (false);
C452::f452($l0, 132);
$l2 = $l5;
$l4 = $l4;
} while (false);
break 2;
} while (false);
do {
do {
$t16 = $l2;
if ($t16) { break 1; }
C483::f483($l0, 132);
$t17 = $l0 + 548; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = C892::f892($l1, $l4);
$l5 = $t18;
do {
$t19 = $l0 + 328; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l2 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0 + 320; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l2 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t22 = $l0 + 324; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (((unpack('V', $__astroPHP_M, $t22)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 328; $t26 = ($l2 + 1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l5 = $l4;
break 2;
} while (false);
C452::f452($l0, 132);
$t27 = $l0 + 548; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l5 = unpack('V', $__astroPHP_M, $t27)[1];
} while (false);
$l2 = 64;
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
$l4 = $l4;
$l6 = $l2;
$t28 = $l0 + 548; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
do {
do {
$t29 = $l0 + 544; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l8 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l8 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l9 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l9 >= 28);
if ($t32) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t33 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l9 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
$t35 = $l2 + 16; $t36 = $l9; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l0 = $l9;
} while (false);
$l2 = $l0;
$l0 = $l2;
do {
$t37 = $l2;
if ($t37) { break 1; }
$t38 = C1786::f1786($l8, 4, 28);
$l0 = $t38;
} while (false);
do {
$l0 = $l0;
$t39 = ($l0 === 0);
if ($t39) { break 1; }
$t40 = $l0 + 20; $t41 = -1; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l0 + 16; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 12; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 8; $t47 = $l6; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l0 + 4; $t49 = $l7; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
