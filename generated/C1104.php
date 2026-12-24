<?php
namespace AstroPHP\Internal\Generated;
final class C1104 {
public static function f1104($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
do {
do {
$t0 = ($l1 < 32);
if ($t0) { break 1; }
$t1 = C1757::f1757($l0, 16);
$l4 = $t1;
$t2 = $l4;
if ($t2) { break 2; }
$l5 = $l3;
$l3 = $l0;
$l6 = $l1;
break 3;
} while (false);
$t3 = ($l1 === 0);
if ($t3) { break 3; }
$l5 = 0;
$l6 = $l3;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l3 = $l6;
do {
do {
$l5 = $l5;
$t4 = (($l0 + $l5) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
$t5 = ($l6 > 191);
if ($t5) { break 1; }
$l6 = $l3;
break 2;
} while (false);
$t6 = ($l7 + ((int)(($l6 > 239)))) & 0xFFFFFFFF;
$l6 = (($l6 > 223)) ? 2 : 1;
$l7 = ((($t6 + $l6) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l3 = ($l6 + $l3) & 0xFFFFFFFF;
do {
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l6 !== (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
C1103::f1103($l2);
} while (false);
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (((unpack('V', $__astroPHP_M, $t10)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t12 = ($l3 << (32 & 63)) | $l7; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l2 + 8; $t14 = ($l6 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = $l3;
} while (false);
$l3 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l3;
$l6 = $l6;
$l7 = $l3;
$t15 = ($l1 !== $l3);
if ($t15) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l0 + $l4) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l3;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l3 = $l6;
do {
do {
$l5 = $l5;
$t16 = (($l0 + $l5) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l6 = ord($__astroPHP_M[$t16]);
$t17 = ($l6 > 191);
if ($t17) { break 1; }
$l6 = $l3;
break 2;
} while (false);
$t18 = ($l7 + ((int)(($l6 > 239)))) & 0xFFFFFFFF;
$l6 = (($l6 > 223)) ? 2 : 1;
$l7 = ((($t18 + $l6) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l3 = ($l6 + $l3) & 0xFFFFFFFF;
do {
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l6 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C1103::f1103($l2);
} while (false);
$t22 = $l2 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (((unpack('V', $__astroPHP_M, $t22)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t24 = ($l3 << (32 & 63)) | $l7; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l2 + 8; $t26 = ($l6 + 1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l6 = $l3;
} while (false);
$l3 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l3;
$l9 = $l6;
$l6 = $l9;
$l7 = $l3;
$t27 = ($l4 !== $l3);
if ($t27) { continue 1; }
break;
}
$l5 = $l9;
$l3 = $l8;
$l6 = ($l1 - $l4) & 0xFFFFFFFF;
} while (false);
$l3 = $l3;
$l7 = $l5;
$l5 = $l6;
$l8 = $l5 & 31;
do {
do {
$l5 = $l5 & 4294967264;
$t28 = $l5;
if ($t28) { break 1; }
$l4 = $l7;
$l10 = $l3;
break 2;
} while (false);
$l11 = ($l3 + $l5) & 0xFFFFFFFF;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = $l3;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l7;
$l7 = $l6;
$l9 = $l5;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
$l3 = ($l7 + $l5) & 0xFFFFFFFF;
$t29 = $l3; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (__s32((__s8_32(ord($__astroPHP_M[$t29])))) <= __s32(4294967295));
if ($t30) { break 2; }
$t31 = (($l3 + 1) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (__s32((__s8_32(ord($__astroPHP_M[$t31])))) < __s32(0));
if ($t32) { break 3; }
$t33 = (($l3 + 2) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = (__s32((__s8_32(ord($__astroPHP_M[$t33])))) < __s32(0));
if ($t34) { break 4; }
$t35 = (($l3 + 3) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (__s32((__s8_32(ord($__astroPHP_M[$t35])))) < __s32(0));
if ($t36) { break 5; }
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l3 = $l5;
$l6 = 32;
$t37 = ($l5 === 32);
if ($t37) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
break 4;
} while (false);
$l6 = ($l5 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l6 = ($l5 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l5 + 3) & 0xFFFFFFFF;
} while (false);
do {
do {
$t38 = ($l6 < 32);
if ($t38) { break 1; }
$l1 = $l1;
break 2;
} while (false);
$l3 = 0;
$l5 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
do {
do {
$l3 = $l3;
$t39 = (($l7 + $l3) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l6 = ord($__astroPHP_M[$t39]);
$t40 = ($l6 > 191);
if ($t40) { break 1; }
$l5 = $l5;
break 2;
} while (false);
$l1 = (($l6 > 223)) ? 2 : 1;
$l4 = ((($l9 + $l3) & 0xFFFFFFFF) + (($l1 + ((int)(($l6 > 239)))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l1 + $l5) & 0xFFFFFFFF;
do {
$t41 = $l2 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l6 !== (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C1103::f1103($l2);
} while (false);
$t44 = $l2 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = (((unpack('V', $__astroPHP_M, $t44)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t46 = ($l5 << (32 & 63)) | $l4; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l2 + 8; $t48 = ($l6 + 1) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l5 = $l5;
} while (false);
$l5 = $l5;
$l1 = $l5;
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l6;
$l5 = $l5;
$t49 = ($l6 !== 32);
if ($t49) { continue 1; }
break;
}
} while (false);
$l1 = $l1;
$l4 = $l1;
$l3 = ($l7 + 32) & 0xFFFFFFFF;
$l10 = $l3;
$l5 = ($l9 + 32) & 0xFFFFFFFF;
$l6 = $l3;
$l7 = $l1;
$t50 = ($l3 < $l11);
if ($t50) { continue 1; }
break;
}
} while (false);
$l1 = $l10;
$l3 = $l4;
$t51 = ($l8 === 0);
if ($t51) { break 1; }
$l4 = ((($l1 - $l0) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l3;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l3 = $l6;
do {
do {
$l5 = $l5;
$t52 = (($l1 + $l5) & 0xFFFFFFFF); if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l6 = ord($__astroPHP_M[$t52]);
$t53 = ($l6 > 191);
if ($t53) { break 1; }
$l6 = $l3;
break 2;
} while (false);
$t54 = ((($l4 + $l7) & 0xFFFFFFFF) + ((int)(($l6 > 239)))) & 0xFFFFFFFF;
$l6 = (($l6 > 223)) ? 2 : 1;
$l7 = ($t54 + $l6) & 0xFFFFFFFF;
$l3 = ($l6 + $l3) & 0xFFFFFFFF;
do {
$t55 = $l2 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l6 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l6 !== (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
C1103::f1103($l2);
} while (false);
$t58 = $l2 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = (((unpack('V', $__astroPHP_M, $t58)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t60 = ($l3 << (32 & 63)) | $l7; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l2 + 8; $t62 = ($l6 + 1) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l6 = $l3;
} while (false);
$l3 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l3;
$l6 = $l6;
$l7 = $l3;
$t63 = ($l8 !== $l3);
if ($t63) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
