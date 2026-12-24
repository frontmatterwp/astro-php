<?php
namespace AstroPHP\Internal\Generated;
final class C814 {
public static function f814($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 31);
if ($t1) { break 1; }
C515::f515(($l3 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l6 >= 28);
if ($t5) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l6 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l7 = $l6;
} while (false);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l8 = unpack('V', $__astroPHP_M, $t11)[1];
$l5 = $l7;
$l7 = $l5;
do {
$t12 = $l5;
if ($t12) { break 1; }
$t13 = C1786::f1786($l4, 4, 28);
$l7 = $t13;
} while (false);
$l7 = $l7;
$t14 = ($l7 === 0);
if ($t14) { break 5; }
$t15 = $l7 + 4; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7; $t18 = $l8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l7 + 20; $t20 = 4294967295; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$l5 = ($l3 + 16) & 0xFFFFFFFF;
$t21 = $l5 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l7 + 16; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l7 + 8; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 296; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) === 101);
if ($t28) { break 2; }
$l7 = $l7;
$l1 = 0;
break 3;
} while (false);
$t29 = $l1 + 288; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l9 = unpack('P', $__astroPHP_M, $t29)[1];
$l5 = ($l9 & 0xFFFFFFFF);
$l6 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$t30 = C538::f538($l5, $l6, 1080704, 4);
$l8 = $t30;
do {
$t31 = $l1 + 328; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l7 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 320; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l7 !== (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t34 = $l1 + 324; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (((unpack('V', $__astroPHP_M, $t34)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 328; $t38 = ($l7 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C484::f484($l1);
$t39 = $l1 + 544; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = C248::f248(unpack('V', $__astroPHP_M, $t39)[1], $l5, $l6, 1080704, 4);
$l7 = $t40;
$l1 = 1;
break 3;
} while (false);
C766::f766($l3, $l1, $l2, 0, $l7);
$t41 = $l3 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l7 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l3; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l1 = ord($__astroPHP_M[$t42]);
} while (false);
$l7 = $l7;
do {
do {
do {
$t43 = $l1 & 255;
if ($t43 === 0) { break 3; } elseif ($t43 === 1) { break 1; } elseif ($t43 === 2) { break 2; } else { break 3; }
} while (false);
$l7 = $l7;
$l1 = 2;
break 3;
} while (false);
C1871::f1871(1080600, 177, 1080688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l7;
$l1 = 1;
} while (false);
$t44 = $l0 + 4; $t45 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = $l1; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
