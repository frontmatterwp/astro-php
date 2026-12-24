<?php
namespace AstroPHP\Internal\Generated;
final class C461 {
public static function f461($l0) {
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
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 212; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = C1749::f1749(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
do {
do {
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l2 === (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
do {
do {
do {
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
$t7 = ($l3 === 60);
if ($t7) { break 1; }
$t8 = ($l3 === 123);
if ($t8) { break 2; }
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 56; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l4 >= $l2);
if ($t11) { break 3; }
$l3 = $l2;
break 4;
} while (false);
do {
$t12 = $l2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (__s32((__s8_32(ord($__astroPHP_M[$t12])))) > __s32(4294967295));
if ($t13) { break 1; }
$t14 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$l0 = 107;
break 8;
} while (false);
$t15 = $l0 + 56; $t16 = ($l2 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l0 = 107;
break 7;
} while (false);
do {
$t17 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (__s32((__s8_32(ord($__astroPHP_M[$t17])))) > __s32(4294967295));
if ($t18) { break 1; }
$t19 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$l0 = 109;
break 7;
} while (false);
$t20 = $l0 + 56; $t21 = ($l2 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l0 = 109;
break 6;
} while (false);
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
$l6 = ($l5 + 32) & 0xFFFFFFFF;
$l2 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l2;
$l2 = ($l5 + $l3) & 0xFFFFFFFF;
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l7 = ord($__astroPHP_M[$t22]);
$t23 = $l7 + 1095360; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ord($__astroPHP_M[$t23]);
if ($t24) { break 2; }
$t25 = (($l2 + 1) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l7 = ord($__astroPHP_M[$t25]);
$t26 = $l7 + 1095360; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ord($__astroPHP_M[$t26]);
if ($t27) { break 5; }
$t28 = (($l2 + 2) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l7 = ord($__astroPHP_M[$t28]);
$t29 = $l7 + 1095360; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ord($__astroPHP_M[$t29]);
if ($t30) { break 4; }
$t31 = (($l2 + 3) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l2 = ord($__astroPHP_M[$t31]);
$t32 = $l2 + 1095360; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ord($__astroPHP_M[$t32]);
if ($t33) { break 3; }
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = $l3;
$t34 = ($l3 === 32);
if ($t34) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l5;
$l2 = $l7;
$l3 = $l3;
break 8;
} while (false);
$l4 = $l5;
$l2 = $l2;
$l3 = ($l3 + 3) & 0xFFFFFFFF;
break 7;
} while (false);
$l4 = $l5;
$l2 = $l7;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
break 6;
} while (false);
$l4 = $l5;
$l2 = $l7;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
$l3 = $l6;
$l2 = $l6;
$t35 = ($l4 >= $l6);
if ($t35) { continue 1; }
break;
}
} while (false);
do {
$l2 = $l3;
$t36 = $l0 + 52; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l7 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l2 === $l7);
if ($t37) { break 1; }
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t38 = (($l2 + $l3) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l5 = ord($__astroPHP_M[$t38]);
$t39 = $l5 + 1095360; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = ord($__astroPHP_M[$t39]);
if ($t40) { break 2; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$t41 = ((($l2 + $l5) & 0xFFFFFFFF) === $l7);
if ($t41) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l2;
$l2 = $l5;
$l3 = $l3;
break 3;
} while (false);
$t42 = $l0 + 56; $t43 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$l0 = 0;
break 3;
} while (false);
$t44 = $l0 + 56; $t45 = ($l4 + $l3) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l2 = $l2;
$t46 = $l1 + 15; $t47 = $l2; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
do {
do {
$t48 = ($l2 !== 60);
if ($t48) { break 1; }
$l3 = 167;
break 2;
} while (false);
$l3 = 167;
$t49 = ($l2 === 123);
if ($t49) { break 1; }
C294::f294($l0, ($l1 + 15) & 0xFFFFFFFF);
$l3 = 0;
} while (false);
$l0 = $l3;
break 2;
} while (false);
$t50 = C826::f826($l0);
$l0 = $t50;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
