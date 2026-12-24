<?php
namespace AstroPHP\Internal\Generated;
final class C93 {
public static function f93($l0, $l1) {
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
do {
do {
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l1 + 32; $t3 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = unpack('V', $__astroPHP_M, $t6)[1];
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
do {
do {
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l4;
if ($t10) { break 1; }
$l5 = $l2;
break 2;
} while (false);
do {
do {
$l3 = $l4 & 7;
$t11 = $l3;
if ($t11) { break 1; }
$l2 = $l2;
$l6 = $l4;
break 2;
} while (false);
$l3 = $l3;
$l7 = $l2;
$l5 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l8;
$t12 = $l7 + 408; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$l7 = $l2;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$l9 = $l2;
$l2 = $l2;
$l6 = $l6;
$t13 = $l8;
if ($t13) { continue 1; }
break;
}
} while (false);
$l3 = $l6;
$l2 = $l2;
$l5 = $l9;
$t14 = ($l4 < 8);
if ($t14) { break 1; }
$l2 = $l2;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = $l2 + 408; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (unpack('V', $__astroPHP_M, $t15)[1]) + 408; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (unpack('V', $__astroPHP_M, $t16)[1]) + 408; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 408; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (unpack('V', $__astroPHP_M, $t18)[1]) + 408; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (unpack('V', $__astroPHP_M, $t19)[1]) + 408; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (unpack('V', $__astroPHP_M, $t20)[1]) + 408; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (unpack('V', $__astroPHP_M, $t21)[1]) + 408; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l2 = unpack('V', $__astroPHP_M, $t22)[1];
$l5 = $l2;
$l2 = $l2;
$l7 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l7;
$t23 = $l7;
if ($t23) { continue 1; }
break;
}
} while (false);
$t24 = $l1 + 8; $t25 = 0; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 4; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; $t29 = 1; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ((unpack('V', $__astroPHP_M, $t30)[1]) !== 1);
if ($t31) { break 3; }
$t32 = $l1 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l7 = unpack('V', $__astroPHP_M, $t34)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
do {
$l5 = $l2;
$l2 = $l7;
$t35 = $l2 + 402; if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$t36 = ($l5 >= ((ord($__astroPHP_M[$t35]) | (ord($__astroPHP_M[$t35 + 1]) << 8))));
if ($t36) { break 1; }
$l7 = $l5;
$l3 = $l3;
$l2 = $l2;
break 3;
} while (false);
do {
do {
$t37 = $l2 + 264; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l5 === 0);
if ($t38) { break 1; }
$t39 = $l2 + 400; if ($t39 < 0 || $t39 + 2 > $__astroPHP_N) __oob($t39);
$l7 = (ord($__astroPHP_M[$t39]) | (ord($__astroPHP_M[$t39 + 1]) << 8));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l5 = $l5;
break 2;
} while (false);
$l7 = $l3;
$l3 = $l2;
$l5 = 0;
} while (false);
$l8 = $l7;
$l2 = $l8;
$l6 = $l3;
$l3 = $l6;
$l5 = $l5;
$l7 = $l5;
$t40 = $l5;
if ($t40) { continue 1; }
break;
}
$l7 = $l8;
$l3 = $l6;
$l2 = 0;
} while (false);
$l10 = $l3;
$l4 = $l7;
$l11 = $l2;
$t41 = ($l11 === 0);
if ($t41) { break 2; }
$l2 = ($l4 + 1) & 0xFFFFFFFF;
do {
do {
$t42 = $l10;
if ($t42) { break 1; }
$l3 = $l11;
$l2 = $l2;
break 2;
} while (false);
$l3 = ((($l11 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
do {
do {
$l2 = $l10 & 7;
$t43 = $l2;
if ($t43) { break 1; }
$l6 = $l3;
$l9 = $l10;
break 2;
} while (false);
$l2 = $l2;
$l3 = $l3;
$l7 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l5;
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l8 = unpack('V', $__astroPHP_M, $t44)[1];
$l6 = ($l8 + 408) & 0xFFFFFFFF;
$l3 = $l6;
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l9;
$l8 = $l8;
$l6 = $l6;
$l9 = $l9;
$t45 = $l5;
if ($t45) { continue 1; }
break;
}
} while (false);
$l3 = $l9;
$l2 = $l6;
$l7 = $l8;
do {
do {
$t46 = ($l10 >= 8);
if ($t46) { break 1; }
$l3 = $l7;
break 2;
} while (false);
$l2 = $l2;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t47 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (unpack('V', $__astroPHP_M, $t47)[1]) + 408; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = (unpack('V', $__astroPHP_M, $t48)[1]) + 408; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = (unpack('V', $__astroPHP_M, $t49)[1]) + 408; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = (unpack('V', $__astroPHP_M, $t50)[1]) + 408; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = (unpack('V', $__astroPHP_M, $t51)[1]) + 408; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = (unpack('V', $__astroPHP_M, $t52)[1]) + 408; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = (unpack('V', $__astroPHP_M, $t53)[1]) + 408; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$l2 = ($l5 + 408) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l7;
$t55 = $l7;
if ($t55) { continue 1; }
break;
}
$l3 = $l5;
} while (false);
$l2 = 0;
} while (false);
$t56 = $l1 + 12; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 8; $t59 = 0; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 4; $t61 = $l3; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l2 = ($l11 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$l3 = ((($l11 + (__mul32($l4, 12))) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF;
} while (false);
$t62 = $l0 + 4; $t63 = $l2; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
return;
} while (false);
C1902::f1902(1060928);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060944);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
