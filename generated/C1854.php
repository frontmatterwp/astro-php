<?php
namespace AstroPHP\Internal\Generated;
final class C1854 {
public static function f1854($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = 963;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = ($l2 < $l1);
if ($t1) { break 1; }
$t2 = ($l2 === $l1);
if ($t2) { break 2; }
break 5;
} while (false);
$t3 = (($l0 + $l2) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) < __s32(4294967232));
if ($t4) { break 4; }
} while (false);
$l4 = ($l0 + $l2) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = __s8_32(ord($__astroPHP_M[$t5]));
$t6 = (__s32($l6) > __s32(4294967295));
if ($t6) { break 1; }
do {
do {
$l7 = ($l4 + 4294967294) & 0xFFFFFFFF;
$t7 = $l7; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l5 = ord($__astroPHP_M[$t7]);
$l8 = __s8_32($l5 & 255);
$t8 = (__s32($l8) < __s32(4294967232));
if ($t8) { break 1; }
$l5 = $l5 & 31;
$l4 = $l7;
break 2;
} while (false);
do {
do {
$l7 = ($l4 + 4294967293) & 0xFFFFFFFF;
$t9 = $l7; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l5 = ord($__astroPHP_M[$t9]);
$l9 = __s8_32($l5 & 255);
$t10 = (__s32($l9) <= __s32(4294967231));
if ($t10) { break 1; }
$l5 = $l5 & 15;
$l4 = $l7;
break 2;
} while (false);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l5 = ((((ord($__astroPHP_M[$t11])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l9 & 63);
} while (false);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ($l8 & 63);
} while (false);
$l6 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ($l6 & 63);
$t12 = ($l5 >= 2);
if ($t12) { break 2; }
$l5 = $l4;
} while (false);
$l4 = ($l6 + 4294967257) & 0xFFFFFFFF;
$t13 = ($l4 <= 19);
if ($t13) { break 2; }
break 3;
} while (false);
$t14 = ($l6 <= 167);
if ($t14) { break 3; }
$t15 = C1913::f1913($l6);
$t16 = $t15;
if ($t16) { break 4; }
break 3;
} while (false);
$t17 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 524417) === 0);
if ($t17) { break 1; }
$l4 = $l5;
break 3;
} while (false);
$l4 = $l5;
$t18 = ($l6 + 4294967202) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t19 = (((($l6 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t19) { break 1; }
$t20 = ($l6 < 170);
if ($t20) { break 6; }
$t21 = C1915::f1915($l6);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = C1916::f1916($l6);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = ($l6 < 453);
if ($t25) { break 6; }
$t26 = C1914::f1914($l6);
$t27 = ($t26 === 0);
if ($t27) { break 6; }
} while (false);
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t28 = ($l4 === 0);
if ($t28) { break 4; }
$t29 = ($l4 < $l1);
if ($t29) { break 3; }
$t30 = ($l4 === $l1);
if ($t30) { break 4; }
break 6;
} while (false);
$t31 = ($l0 !== $l4);
if ($t31) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = (($l0 + $l4) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = (__s32((__s8_32(ord($__astroPHP_M[$t32])))) < __s32(4294967232));
if ($t33) { break 3; }
} while (false);
$l3 = 962;
$t34 = ($l4 === $l1);
if ($t34) { break 1; }
$l7 = ($l0 + $l1) & 0xFFFFFFFF;
$l4 = ($l0 + $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t35 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l6 = __s8_32(ord($__astroPHP_M[$t35]));
$t36 = (__s32($l6) <= __s32(4294967295));
if ($t36) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = $l6 & 255;
break 2;
} while (false);
$t37 = $l4 + 1; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l5 = (ord($__astroPHP_M[$t37])) & 63;
$l0 = $l6 & 31;
do {
do {
$t38 = ($l6 > 4294967263);
if ($t38) { break 1; }
$l6 = (($l0 << (6 & 31)) & 0xFFFFFFFF) | $l5;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t39 = $l4 + 2; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t39])) & 63);
do {
$t40 = ($l6 >= 4294967280);
if ($t40) { break 1; }
$l6 = $l5 | (($l0 << (12 & 31)) & 0xFFFFFFFF);
$l4 = ($l4 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$t41 = $l4 + 3; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l6 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t41])) & 63)) | ((($l0 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
} while (false);
$t42 = ($l6 < 128);
if ($t42) { break 1; }
$t43 = ($l6 <= 167);
if ($t43) { break 2; }
$t44 = C1913::f1913($l6);
$t45 = $t44;
if ($t45) { break 3; }
break 2;
} while (false);
do {
$l5 = ($l6 + 4294967257) & 0xFFFFFFFF;
$t46 = ($l5 > 19);
if ($t46) { break 1; }
$t47 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 524417;
if ($t47) { break 3; }
} while (false);
$t48 = ($l6 + 4294967202) & 0xFFFFFFFF;
if ($t48 === 0) { break 2; } elseif ($t48 === 1) { break 1; } elseif ($t48 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t49 = (((($l6 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t49) { break 1; }
$t50 = ($l6 < 170);
if ($t50) { break 4; }
$t51 = C1915::f1915($l6);
$t52 = $t51;
if ($t52) { break 1; }
$t53 = C1916::f1916($l6);
$t54 = $t53;
if ($t54) { break 1; }
$t55 = ($l6 < 453);
if ($t55) { break 4; }
$t56 = C1914::f1914($l6);
$t57 = ($t56 === 0);
if ($t57) { break 4; }
} while (false);
$s0 = 963;
return $s0;
} while (false);
$t58 = ($l4 !== $l7);
if ($t58) { continue 1; }
break;
}
} while (false);
$s0 = $l3;
return $s0;
} while (false);
C1898::f1898($l0, $l1, $l4, $l1, 1151540);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l0, $l1, 0, $l2, 1151524);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
