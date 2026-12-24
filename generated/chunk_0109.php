<?php
namespace AstroPHP\Internal\Generated;
function f3003($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__astroPHP_G0 - 784) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
__fill($__astroPHP_M, ($l3 + 4) & 0xFFFFFFFF, 0, 777);
$l4 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l5 = ((($l3 + 4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = ($l3 + 4) & 0xFFFFFFFF;
$l7 = 0;
$l4 = $l2;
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
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t1 = $l8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l9 = ord($__astroPHP_M[$t1]);
$t2 = ($l9 === 48);
if ($t2) { break 1; }
$l10 = ($l9 + 4294967248) & 0xFFFFFFFF;
$t3 = (($l10 & 255) > 9);
if ($t3) { break 4; }
$l11 = ($l1 + $l7) & 0xFFFFFFFF;
$l8 = (($l7 ^ 4294967295) + $l2) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l7 = $l9;
$t4 = ($l7 > 767);
if ($t4) { break 1; }
$t5 = (($l5 + $l7) & 0xFFFFFFFF); $t6 = $l10; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
} while (false);
do {
$t7 = ($l8 === $l7);
if ($t7) { break 1; }
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$t8 = (((($l11 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l12 = ord($__astroPHP_M[$t8]);
$l10 = ($l12 + 4294967248) & 0xFFFFFFFF;
$t9 = (($l10 & 255) > 9);
if ($t9) { break 5; }
continue 2;
} while (false);
break;
}
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$t10 = $l6; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l8 = ($l9 + $l11) & 0xFFFFFFFF;
$l11 = 0;
$l10 = 0;
break 9;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t12 = ($l2 !== $l7);
if ($t12) { continue 1; }
break;
}
$l4 = 0;
break 14;
} while (false);
$t13 = $l3 + 4; $t14 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l8 = ($l11 + $l9) & 0xFFFFFFFF;
$l10 = ($l4 - $l9) & 0xFFFFFFFF;
$t15 = (($l12 & 255) === 46);
if ($t15) { break 2; }
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = 0;
break 6;
} while (false);
$l10 = ($l2 - $l7) & 0xFFFFFFFF;
$l4 = 0;
$t16 = $l3 + 4; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
$t18 = ($l9 === 46);
if ($t18) { break 1; }
$l11 = 0;
break 7;
} while (false);
$l11 = ((($l1 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l12 = (($l7 ^ 4294967295) + $l2) & 0xFFFFFFFF;
break 2;
} while (false);
$l12 = (($l9 ^ 4294967295) + $l4) & 0xFFFFFFFF;
$l11 = ((($l11 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t19 = ($l9 === 0);
if ($t19) { break 1; }
$l10 = $l12;
$l4 = $l11;
break 2;
} while (false);
do {
$t20 = $l12;
if ($t20) { break 1; }
$l9 = 0;
$l10 = 0;
$l8 = $l11;
break 3;
} while (false);
$l8 = ($l8 + $l10) & 0xFFFFFFFF;
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = ($l11 + $l7) & 0xFFFFFFFF;
$t21 = $l4; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) !== 48);
if ($t22) { break 2; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t23 = ($l12 !== $l7);
if ($t23) { continue 1; }
break;
}
$l9 = 0;
$l10 = 0;
break 3;
} while (false);
$l10 = ($l12 - $l7) & 0xFFFFFFFF;
$l9 = 0;
} while (false);
do {
do {
do {
$t24 = ($l10 < 8);
if ($t24) { break 1; }
$l7 = ($l9 + 8) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t25 = ($l7 >= 768);
if ($t25) { break 4; }
$t26 = $l4; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l13 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = __add64($l13, 5063812098665367110);
$l13 = __add64($l13, -3472328296227680304);
$t28 = ((($t27 | $l13) & -9187201950435737472) !== 0);
if ($t28) { break 4; }
do {
$t29 = ((($l7 + 4294967288) & 0xFFFFFFFF) > 768);
if ($t29) { break 1; }
$t30 = (((($l3 + 4) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF); $t31 = $l13; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l3 + 4; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967288) & 0xFFFFFFFF;
$t34 = ($l10 <= 7);
if ($t34) { break 3; }
continue 2;
} while (false);
break;
}
f2958(($l7 + 4294967288) & 0xFFFFFFFF, 768, 768, 1147288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l7 + 4294967288) & 0xFFFFFFFF;
} while (false);
$t35 = $l10;
if ($t35) { break 2; }
$l10 = 0;
$l8 = $l4;
break 3;
} while (false);
$l9 = ($l7 + 4294967288) & 0xFFFFFFFF;
} while (false);
do {
do {
$t36 = $l4; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$l11 = ((ord($__astroPHP_M[$t36])) + 4294967248) & 0xFFFFFFFF;
$t37 = (($l11 & 255) <= 9);
if ($t37) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l4;
do {
$l7 = $l9;
$t38 = ($l7 > 767);
if ($t38) { break 1; }
$t39 = (($l5 + $l7) & 0xFFFFFFFF); $t40 = $l11; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
} while (false);
do {
$t41 = ($l10 === 1);
if ($t41) { break 1; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$l4 = ($l8 + 1) & 0xFFFFFFFF;
$t42 = $l8; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l11 = ((ord($__astroPHP_M[$t42])) + 4294967248) & 0xFFFFFFFF;
$t43 = (($l11 & 255) > 9);
if ($t43) { break 3; }
continue 2;
} while (false);
break;
}
$l10 = 0;
} while (false);
$l9 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t44 = $l3 + 4; $t45 = $l9; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$l11 = ($l10 - $l12) & 0xFFFFFFFF;
$t46 = $l3 + 8; $t47 = $l11; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
do {
$t48 = $l9;
if ($t48) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l7 = ($l2 - $l10) & 0xFFFFFFFF;
$t49 = ($l2 < $l10);
if ($t49) { break 2; }
$l4 = 0;
do {
$t50 = ($l2 === $l10);
if ($t50) { break 1; }
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t51 = (($l2 + $l7) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = ((ord($__astroPHP_M[$t51])) + 4294967250) & 0xFFFFFFFF;
if ($t52 === 0) { break 2; } elseif ($t52 === 1) { break 4; } elseif ($t52 === 2) { break 1; } else { break 4; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t53 = $l7;
if ($t53) { continue 1; }
break;
}
} while (false);
$l11 = ($l11 + $l9) & 0xFFFFFFFF;
$t54 = $l3 + 8; $t55 = $l11; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l4 = ($l9 - $l4) & 0xFFFFFFFF;
$t56 = $l3 + 4; $t57 = $l4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = ($l4 < 769);
if ($t58) { break 1; }
$l4 = 768;
$t59 = $l3 + 4; $t60 = 768; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 780; $t62 = 1; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
} while (false);
$t63 = ($l10 === 0);
if ($t63) { break 5; }
$t64 = $l8; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = (((ord($__astroPHP_M[$t64])) | 32) !== 101);
if ($t65) { break 5; }
do {
$l1 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t66 = $l1;
if ($t66) { break 1; }
$l7 = 0;
break 5;
} while (false);
do {
do {
$l2 = ($l8 + 1) & 0xFFFFFFFF;
$t67 = $l2; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$l12 = ord($__astroPHP_M[$t67]);
$t68 = ($l12 + 4294967253) & 0xFFFFFFFF;
if ($t68 === 0) { break 1; } elseif ($t68 === 1) { break 2; } elseif ($t68 === 2) { break 1; } else { break 2; }
} while (false);
$l1 = ($l10 + 4294967294) & 0xFFFFFFFF;
$t69 = ($l1 === 0);
if ($t69) { break 3; }
$l2 = ($l8 + 2) & 0xFFFFFFFF;
} while (false);
$l8 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t70 = $l2; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$l9 = (((ord($__astroPHP_M[$t70])) + 4294967248) & 0xFFFFFFFF) & 255;
$t71 = ($l9 > 9);
if ($t71) { break 4; }
$l9 = ((__mul32($l7, 10)) + $l9) & 0xFFFFFFFF;
$l10 = (int)((__s32($l7) < __s32(65536)));
$l7 = ($l10) ? $l9 : $l7;
$l8 = ($l10) ? $l9 : $l8;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t72 = $l1;
if ($t72) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(0, $l7, $l2, 1147304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
} while (false);
$l7 = (($l12 === 45)) ? ((0 - $l8) & 0xFFFFFFFF) : $l8;
} while (false);
$t73 = $l3 + 8; $t74 = ($l11 + $l7) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
} while (false);
$t75 = ($l4 > 18);
if ($t75) { break 2; }
} while (false);
$l7 = (19 - $l4) & 0xFFFFFFFF;
$t76 = ($l7 === 0);
if ($t76) { break 1; }
__fill($__astroPHP_M, ((((($l3 + 4) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, $l7);
} while (false);
__copy($__astroPHP_M, $l0, ($l3 + 4) & 0xFFFFFFFF, 780);
$__astroPHP_G0 = ($l3 + 784) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3004($l0, $l1, $l2) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = 0;
$l8 = $l2;
$l9 = $l1;
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l2 < 8);
if ($t0) { break 1; }
$l3 = 0;
$l9 = $l1;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = $l9; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = __add64($l4, 5063812098665367110);
$l4 = __add64($l4, -3472328296227680304);
$t3 = (((int)(((($t2 | $l4) & -9187201950435737472) === 0))) === 0);
if ($t3) { break 3; }
$l4 = __add64((__mul64($l4, 10)), (__shru64($l4, 8)));
$l3 = __add64((__shru64((__add64((__mul64(((__shru64($l4, 16)) & 1095216660735), 42949672960001)), (__mul64(($l4 & 1095216660735), 4294967296000100)))), 32)), (__mul64($l3, 100000000)));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
$t4 = ($l8 > 7);
if ($t4) { continue 1; }
break;
}
} while (false);
$t5 = ($l8 === 0);
if ($t5) { break 2; }
} while (false);
$l10 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = ($l9 + $l10) & 0xFFFFFFFF;
$t6 = $l11; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l12 = ord($__astroPHP_M[$t6]);
$l13 = ($l12 + 4294967248) & 0xFFFFFFFF;
$t7 = (($l13 & 255) > 9);
if ($t7) { break 3; }
$l3 = __add64((__mul64($l3, 10)), ($l13 & 255));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t8 = ($l8 !== $l10);
if ($t8) { continue 1; }
break;
}
} while (false);
$t9 = ($l2 === 0);
if ($t9) { break 2; }
$l4 = 0;
$l12 = 1;
$l14 = 0;
$l10 = $l2;
$l5 = 0;
break 3;
} while (false);
$l14 = ($l8 - $l10) & 0xFFFFFFFF;
do {
do {
$t10 = (($l12 & 255) === 46);
if ($t10) { break 1; }
$l5 = 0;
$l12 = 0;
$l9 = $l14;
break 2;
} while (false);
$l11 = ((($l9 + $l10) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l9 = (($l10 ^ 4294967295) + $l8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t11 = (__s32($l14) < __s32(9));
if ($t11) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l4 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = __add64($l4, 5063812098665367110);
$l4 = __add64($l4, -3472328296227680304);
$t14 = (((int)(((($t13 | $l4) & -9187201950435737472) === 0))) === 0);
if ($t14) { break 3; }
$l4 = __add64((__mul64($l4, 10)), (__shru64($l4, 8)));
$l3 = __add64((__shru64((__add64((__mul64(((__shru64($l4, 16)) & 1095216660735), 42949672960001)), (__mul64(($l4 & 1095216660735), 4294967296000100)))), 32)), (__mul64($l3, 100000000)));
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967288) & 0xFFFFFFFF;
$t15 = ($l9 > 7);
if ($t15) { continue 1; }
break;
}
} while (false);
$t16 = ($l9 === 0);
if ($t16) { break 2; }
} while (false);
$l13 = $l11;
$l11 = ($l13 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t17 = $l13; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l12 = ((ord($__astroPHP_M[$t17])) + 4294967248) & 0xFFFFFFFF;
$t18 = (($l12 & 255) <= 9);
if ($t18) { break 1; }
$l11 = $l13;
break 4;
} while (false);
$l3 = __add64((__mul64($l3, 10)), ($l12 & 255));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t19 = $l9;
if ($t19) { continue 1; }
break;
}
} while (false);
$l9 = 0;
} while (false);
$l12 = (($l10 ^ 4294967295) + (($l8 - $l9) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = __s32((((((($l9 - $l8) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF));
} while (false);
$l13 = 2;
$l10 = ((($l12 + (($l2 - $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
$t20 = ($l10 === 0);
if ($t20) { break 3; }
$l4 = 0;
do {
$t21 = $l9;
if ($t21) { break 1; }
$l12 = 1;
break 3;
} while (false);
do {
$t22 = $l11; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (((ord($__astroPHP_M[$t22])) | 32) === 101);
if ($t23) { break 1; }
$l12 = 0;
break 3;
} while (false);
$l12 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t24 = ($l12 === 0);
if ($t24) { break 3; }
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t25 = $l11 + 1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l15 = ord($__astroPHP_M[$t25]);
$l16 = $l15;
do {
do {
$t26 = ($l15 + 4294967253) & 0xFFFFFFFF;
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 2; } elseif ($t26 === 2) { break 1; } else { break 2; }
} while (false);
$l12 = ($l9 + 4294967294) & 0xFFFFFFFF;
$t27 = ($l12 === 0);
if ($t27) { break 4; }
$l8 = ($l11 + 2) & 0xFFFFFFFF;
$t28 = $l11 + 2; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l16 = ord($__astroPHP_M[$t28]);
} while (false);
$t29 = (((($l16 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t29) { break 3; }
$l6 = 0;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t30 = $l8; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l9 = ((ord($__astroPHP_M[$t30])) + 4294967248) & 0xFFFFFFFF;
$t31 = (($l9 & 255) > 9);
if ($t31) { break 2; }
$l7 = __add64((__mul64($l4, 10)), ($l9 & 255));
$l9 = (int)(($l4 < 65536));
$l4 = ($l9) ? $l7 : $l4;
$l6 = ($l9) ? $l7 : $l6;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t32 = $l12;
if ($t32) { continue 1; }
break;
}
$l12 = 0;
} while (false);
$l4 = (($l15 === 45)) ? (__sub64(0, $l6)) : $l6;
$l5 = __add64($l4, $l5);
$l12 = (int)(($l12 === 0));
break 2;
} while (false);
$t33 = $l0 + 17; $t34 = 2; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
return;
} while (false);
do {
do {
$t35 = (__s32($l10) >= __s32(20));
if ($t35) { break 1; }
$l13 = 0;
break 2;
} while (false);
do {
do {
do {
$t36 = ($l2 === 0);
if ($t36) { break 1; }
$l8 = ($l10 + 4294967277) & 0xFFFFFFFF;
$l13 = $l2;
$l9 = $l1;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t37 = $l9; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l10 = ord($__astroPHP_M[$t37]);
$t38 = ($l10 + 4294967250) & 0xFFFFFFFF;
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 3; } elseif ($t38 === 2) { break 1; } else { break 3; }
} while (false);
$l11 = ($l10 + 4294967249) & 0xFFFFFFFF;
$l8 = ($l8 - ((($l11 > $l10)) ? 0 : $l11)) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t39 = $l13;
if ($t39) { continue 1; }
break;
}
} while (false);
do {
$t40 = (__s32($l8) >= __s32(1));
if ($t40) { break 1; }
$l13 = 0;
break 5;
} while (false);
$l9 = (0 - $l2) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l9;
$t41 = $l1; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l8 = ((ord($__astroPHP_M[$t41])) + 4294967248) & 0xFFFFFFFF;
$t42 = (($l8 & 255) > 9);
if ($t42) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l9 = ($l10 + 1) & 0xFFFFFFFF;
do {
$l3 = __add64((__mul64($l3, 10)), ($l8 & 255));
$t43 = __ltu64(999999999999999999, $l3);
if ($t43) { break 1; }
$t44 = $l9;
if ($t44) { continue 2; }
} while (false);
break;
}
$t45 = __ltu64(999999999999999999, $l3);
if ($t45) { break 4; }
$t46 = ($l10 === 4294967295);
if ($t46) { break 3; }
$l9 = (0 - $l9) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = (0 - $l10) & 0xFFFFFFFF;
} while (false);
do {
$l11 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t47 = $l11;
if ($t47) { break 1; }
$l9 = (0 - $l11) & 0xFFFFFFFF;
break 4;
} while (false);
$l10 = ($l1 + 1) & 0xFFFFFFFF;
$l9 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t48 = $l10; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l8 = ((ord($__astroPHP_M[$t48])) + 4294967248) & 0xFFFFFFFF;
$t49 = (($l8 & 255) <= 9);
if ($t49) { break 1; }
$l9 = ($l9 - $l11) & 0xFFFFFFFF;
break 5;
} while (false);
$l13 = ($l9 + 4294967295) & 0xFFFFFFFF;
do {
$l3 = __add64((__mul64($l3, 10)), ($l8 & 255));
$t50 = __ltu64(999999999999999999, $l3);
if ($t50) { break 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l9 !== 1));
$l9 = $l13;
$t51 = $l8;
if ($t51) { continue 2; }
} while (false);
break;
}
$l9 = ($l13 - $l11) & 0xFFFFFFFF;
break 3;
} while (false);
f2958(1, 0, 0, 1148776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = (0 - (($l14 + $l9) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$l5 = __add64($l4, (__s32($l9)));
$l13 = 1;
} while (false);
do {
$t52 = $l12;
if ($t52) { break 1; }
$t53 = $l0 + 17; $t54 = 2; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
return;
} while (false);
$t55 = $l0 + 16; $t56 = 0; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$t57 = $l0 + 8; $t58 = $l3; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l0; $t60 = $l5; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
} while (false);
$t61 = $l0 + 17; $t62 = $l13; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3005() {
\AstroPHP\Internal\Budget::enter();
try {
f2957(1159208, 153, 1159284);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3006($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = 7 << (32 & 63);
$t4 = $l3 + 24; $t5 = $l4 | ((($l3 + 12) & 0xFFFFFFFF)); if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l3 + 16; $t7 = $l4 | ((($l3 + 8) & 0xFFFFFFFF)); if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
f2957(1060741, ($l3 + 16) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3007($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 3;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l0 = ord($__astroPHP_M[$t0]);
$l4 = $l0;
do {
$t1 = ($l0 < 10);
if ($t1) { break 1; }
$l3 = 1;
$l4 = __divu($l0, 100);
$t2 = ((((($l0 - (__mul32($l4, 100))) & 0xFFFFFFFF) & 255) << (1 & 31)) & 0xFFFFFFFF) + 1143314; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 14; $t4 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
} while (false);
do {
do {
$t5 = ($l0 === 0);
if ($t5) { break 1; }
$t6 = ($l4 === 0);
if ($t6) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t7 = (($l4 << (1 & 31)) & 0xFFFFFFFF) + 1143315; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (((($l2 + 13) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t9 = ord($__astroPHP_M[$t7]); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
} while (false);
$t10 = f2973($l1, 1, 1, 0, ((($l2 + 13) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, $l3 ^ 3);
$l3 = $t10;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3008($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 0);
if ($t4) { break 1; }
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
global $__astroPHP_T;
$t6 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t5)[1]])($l3, 1159302, 4);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t8 = $l0; $t9 = (int)(($l1 === 10)); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
global $__astroPHP_T;
$t11 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t10)[1]])($l3, $l1);
return $t11;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3009($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = ((($l3 & 15) + 1159570) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (((((($l2 + 14) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t3 = ord($__astroPHP_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 >> (4 & 31)) & 15;
$t4 = $l3;
if ($t4) { continue 1; }
break;
}
$t5 = f2973($l1, 1, 1159568, 2, ((((($l2 + 14) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3010($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 10;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$l0 = (__s32($l4) >> (31 & 31)) & 0xFFFFFFFF;
$l5 = (($l4 ^ $l0) - $l0) & 0xFFFFFFFF;
$t1 = ($l5 < 1000);
if ($t1) { break 1; }
$l3 = 10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l0 = $l5;
$l5 = __divu($l0, 10000);
$l7 = ($l0 - (__mul32($l5, 10000))) & 0xFFFFFFFF;
$l8 = __divu(($l7 & 65535), 100);
$t2 = (($l8 << (1 & 31)) & 0xFFFFFFFF) + 1143314; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$t3 = (($l6 + 4294967292) & 0xFFFFFFFF); $t4 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = ((((($l7 - (__mul32($l8, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1143314; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$t6 = (($l6 + 4294967294) & 0xFFFFFFFF); $t7 = (ord($__astroPHP_M[$t5]) | (ord($__astroPHP_M[$t5 + 1]) << 8)); if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t8 = ($l0 > 9999999);
if ($t8) { continue 1; }
break;
}
} while (false);
do {
do {
$t9 = ($l5 > 9);
if ($t9) { break 1; }
$l0 = $l5;
break 2;
} while (false);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l0 = __divu(($l5 & 65535), 100);
$t10 = ((((($l5 - (__mul32($l0, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1143314; if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$t11 = (((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t12 = (ord($__astroPHP_M[$t10]) | (ord($__astroPHP_M[$t10 + 1]) << 8)); if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255);
} while (false);
do {
do {
$t13 = ($l4 === 0);
if ($t13) { break 1; }
$t14 = ($l0 === 0);
if ($t14) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t15 = (($l0 << (1 & 31)) & 0xFFFFFFFF) + 1143315; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t17 = ord($__astroPHP_M[$t15]); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
} while (false);
$t18 = f2973($l1, ($l4 ^ 4294967295) >> (31 & 31), 1, 0, ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (10 - $l3) & 0xFFFFFFFF);
$l3 = $t18;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3011($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 1;
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
global $__astroPHP_T;
$t3 = ($__astroPHP_T[$l7])($l5, 34);
$t4 = $t3;
if ($t4) { break 1; }
do {
do {
do {
do {
$t5 = $l1;
if ($t5) { break 1; }
$l8 = 0;
$l2 = 0;
break 2;
} while (false);
$l9 = (0 - $l1) & 0xFFFFFFFF;
$l8 = 0;
$l10 = 0;
$l11 = $l1;
$l12 = $l0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = ($l12 + $l11) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l14 = ($l12 + $l2) & 0xFFFFFFFF;
$t6 = $l14; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l15 = ord($__astroPHP_M[$t6]);
$t7 = (((($l15 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t7) { break 2; }
$t8 = ($l15 === 34);
if ($t8) { break 2; }
$t9 = ($l15 === 92);
if ($t9) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t10 = ($l11 !== $l2);
if ($t10) { continue 1; }
break;
}
$l2 = ($l10 + $l11) & 0xFFFFFFFF;
break 3;
} while (false);
$l12 = ($l14 + 1) & 0xFFFFFFFF;
do {
do {
$t11 = $l14; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l15 = __s8_32(ord($__astroPHP_M[$t11]));
$t12 = (__s32($l15) <= __s32(4294967295));
if ($t12) { break 1; }
$l15 = $l15 & 255;
break 2;
} while (false);
$t13 = $l12; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l11 = (ord($__astroPHP_M[$t13])) & 63;
$l16 = $l15 & 31;
$l12 = ($l14 + 2) & 0xFFFFFFFF;
do {
$t14 = ($l15 > 4294967263);
if ($t14) { break 1; }
$l15 = (($l16 << (6 & 31)) & 0xFFFFFFFF) | $l11;
break 2;
} while (false);
$t15 = $l12; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l11 = (($l11 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t15])) & 63);
$l12 = ($l14 + 3) & 0xFFFFFFFF;
do {
$t16 = ($l15 >= 4294967280);
if ($t16) { break 1; }
$l15 = $l11 | (($l16 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l12; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l15 = ((($l11 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t17])) & 63)) | ((($l16 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l12 = ($l14 + 4) & 0xFFFFFFFF;
} while (false);
f2962($l3, $l15, 0, 1);
do {
$t18 = $l3 + 13; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l14 = ord($__astroPHP_M[$t18]);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l16 = ord($__astroPHP_M[$t19]);
$l17 = ($l14 - $l16) & 0xFFFFFFFF;
$t20 = (($l17 & 255) === 1);
if ($t20) { break 1; }
do {
do {
$l11 = ($l10 + $l2) & 0xFFFFFFFF;
$t21 = ($l8 > $l11);
if ($t21) { break 1; }
$t22 = ($l11 > $l1);
if ($t22) { break 1; }
do {
$t23 = ($l8 === $l1);
if ($t23) { break 1; }
do {
$t24 = ($l8 === 0);
if ($t24) { break 1; }
$t25 = (($l0 + $l8) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = (__s32((__s8_32(ord($__astroPHP_M[$t25])))) <= __s32(4294967231));
if ($t26) { break 3; }
} while (false);
$t27 = ((($l11 + $l9) & 0xFFFFFFFF) === 0);
if ($t27) { break 1; }
$t28 = (((($l0 + $l10) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (__s32((__s8_32(ord($__astroPHP_M[$t28])))) <= __s32(4294967231));
if ($t29) { break 2; }
} while (false);
$t30 = $l6 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l11 = unpack('V', $__astroPHP_M, $t30)[1];
global $__astroPHP_T;
$t31 = ($__astroPHP_T[$l11])($l5, ($l0 + $l8) & 0xFFFFFFFF, ((($l10 - $l8) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
break 8;
} while (false);
f2984($l0, $l1, $l8, $l11, 1159588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t33 = ($l14 < 129);
if ($t33) { break 1; }
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
global $__astroPHP_T;
$t35 = ($__astroPHP_T[$l7])($l5, unpack('V', $__astroPHP_M, $t34)[1]);
$t36 = $t35;
if ($t36) { break 8; }
break 2;
} while (false);
global $__astroPHP_T;
$t37 = ($__astroPHP_T[$l11])($l5, ($l3 + $l16) & 0xFFFFFFFF, $l17);
$t38 = $t37;
if ($t38) { break 7; }
} while (false);
do {
do {
$t39 = ($l15 >= 128);
if ($t39) { break 1; }
$l14 = 1;
break 2;
} while (false);
do {
$t40 = ($l15 >= 2048);
if ($t40) { break 1; }
$l14 = 2;
break 2;
} while (false);
$l14 = (($l15 < 65536)) ? 3 : 4;
} while (false);
$l8 = ((($l14 + $l10) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
} while (false);
do {
do {
$t41 = ($l15 >= 128);
if ($t41) { break 1; }
$l15 = 1;
break 2;
} while (false);
do {
$t42 = ($l15 >= 2048);
if ($t42) { break 1; }
$l15 = 2;
break 2;
} while (false);
$l15 = (($l15 < 65536)) ? 3 : 4;
} while (false);
$l15 = ($l15 + $l10) & 0xFFFFFFFF;
$l10 = ($l15 + $l2) & 0xFFFFFFFF;
$l11 = ($l13 - $l12) & 0xFFFFFFFF;
$t43 = $l11;
if ($t43) { continue 1; }
break;
}
$l2 = ($l15 + $l2) & 0xFFFFFFFF;
} while (false);
$t44 = ($l8 > $l2);
if ($t44) { break 2; }
$t45 = ($l2 > $l1);
if ($t45) { break 2; }
$t46 = ($l8 === $l1);
if ($t46) { break 1; }
do {
$t47 = ($l8 === 0);
if ($t47) { break 1; }
$t48 = (($l0 + $l8) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (__s32((__s8_32(ord($__astroPHP_M[$t48])))) <= __s32(4294967231));
if ($t49) { break 3; }
} while (false);
$t50 = ($l2 === $l1);
if ($t50) { break 1; }
$t51 = (($l0 + $l2) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (__s32((__s8_32(ord($__astroPHP_M[$t51])))) < __s32(4294967232));
if ($t52) { break 2; }
} while (false);
$t53 = $l6 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
global $__astroPHP_T;
$t54 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t53)[1]])($l5, ($l0 + $l8) & 0xFFFFFFFF, ($l2 - $l8) & 0xFFFFFFFF);
$t55 = $t54;
if ($t55) { break 3; }
global $__astroPHP_T;
$t56 = ($__astroPHP_T[$l7])($l5, 34);
$l4 = $t56;
break 3;
} while (false);
f2984($l0, $l1, $l8, $l2, 1159604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3012($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l3 = ($__astroPHP_G0 - 816) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
$t1 = $l0; $t2 = 1; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255);
break 2;
} while (false);
do {
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$t4 = ($l4 + 4294967253) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } else { break 2; }
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
f3004(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
do {
do {
do {
do {
$t6 = $l3 + 49; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l5 = ord($__astroPHP_M[$t6]);
$t7 = ($l5 === 2);
if ($t7) { break 1; }
$t8 = $l3 + 40; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l12 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 32; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l13 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = __ltu64((__add64($l13, -38)), -60);
if ($t10) { break 4; }
$t11 = __ltu64(9007199254740992, $l12);
if ($t11) { break 4; }
$t12 = $l5 & 1;
if ($t12) { break 4; }
do {
$t13 = ($l13 > 22);
if ($t13) { break 1; }
$l2 = ($l13 & 0xFFFFFFFF);
$l15 = __u64tof($l12);
$t14 = ($l13 < 0);
if ($t14) { break 3; }
$t15 = (($l2 << (3 & 31)) & 0xFFFFFFFF) + 1159312; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l15 = (unpack('e', $__astroPHP_M, $t15)[1]) * $l15;
break 4;
} while (false);
$t16 = (((((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1141912) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
f3028($l3, $l12, 0, unpack('P', $__astroPHP_M, $t16)[1], 0);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('P', $__astroPHP_M, $t17)[1]) !== 0);
if ($t18) { break 4; }
$t19 = $l3; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l14 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = __ltu64(9007199254740992, $l14);
if ($t20) { break 4; }
$l15 = (__u64tof($l14)) * (1.0E+22);
break 3;
} while (false);
do {
do {
do {
do {
$t21 = ($l2 + 4294967293) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 4; } elseif ($t21 === 2) { break 4; } elseif ($t21 === 3) { break 4; } elseif ($t21 === 4) { break 4; } elseif ($t21 === 5) { break 1; } else { break 4; }
} while (false);
$t22 = $l1; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = (((unpack('P', $__astroPHP_M, $t22)[1]) & -2314885530818453537) !== 6436850368004902473);
if ($t23) { break 3; }
$l15 = INF;
break 2;
} while (false);
do {
$t24 = $l1; if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 2; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l12 = (((ord($__astroPHP_M[$t24]) | (ord($__astroPHP_M[$t24 + 1]) << 8))) | ((ord($__astroPHP_M[$t25])) << (16 & 63))) & 14671839;
$t26 = ($l12 !== 4607561);
if ($t26) { break 1; }
$l15 = INF;
break 2;
} while (false);
$t27 = ($l12 !== 5128526);
if ($t27) { break 2; }
$l15 = NAN;
} while (false);
$t28 = $l0 + 8; $t29 = (($l4 === 45)) ? (-$l15) : $l15; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__stb($__astroPHP_M, $t28, pack('e', $t29));
$t30 = $l0; $t31 = 0; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
break 7;
} while (false);
$t32 = $l0 + 1; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = 1; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
break 6;
} while (false);
$t36 = ((1159312 - (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l15 = __fdiv($l15, (unpack('e', $__astroPHP_M, $t36)[1]));
} while (false);
$t37 = $l0; $t38 = 0; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l0 + 8; $t40 = (($l4 === 45)) ? (-$l15) : $l15; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__stb($__astroPHP_M, $t39, pack('e', $t40));
break 4;
} while (false);
f2954(($l3 + 16) & 0xFFFFFFFF, $l13, $l12);
$t41 = $l3 + 24; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = (($l5 & 1) === 0);
if ($t42) { break 2; }
$t43 = (__s32($l6) <= __s32(4294967295));
if ($t43) { break 2; }
f2954(($l3 + 32) & 0xFFFFFFFF, $l13, __add64($l12, 1));
$t44 = $l3 + 40; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l3 + 16; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l3 + 32; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l6 = (((unpack('P', $__astroPHP_M, $t45)[1]) === (unpack('P', $__astroPHP_M, $t46)[1]))) ? ((($l6 === (unpack('V', $__astroPHP_M, $t44)[1]))) ? $l6 : 4294967295) : 4294967295;
break 2;
} while (false);
$t47 = $l0; $t48 = 257; if ($t47 < 0 || $t47 + 2 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255);
break 2;
} while (false);
do {
do {
$t49 = (__s32($l6) < __s32(0));
if ($t49) { break 1; }
$t50 = $l3 + 16; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l12 = unpack('P', $__astroPHP_M, $t50)[1];
break 2;
} while (false);
f3003(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
$l12 = 0;
do {
do {
$t51 = $l3 + 32; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ((unpack('V', $__astroPHP_M, $t51)[1]) === 0);
if ($t52) { break 1; }
$t53 = $l3 + 36; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l2 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = (__s32($l2) < __s32(4294966972));
if ($t54) { break 1; }
$l6 = 2047;
$t55 = (__s32($l2) > __s32(309));
if ($t55) { break 3; }
do {
$t56 = (__s32($l2) >= __s32(1));
if ($t56) { break 1; }
$l1 = 0;
break 3;
} while (false);
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = 60;
do {
$t57 = ($l2 >= 19);
if ($t57) { break 1; }
$t58 = $l2 + 1142248; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l5 = ord($__astroPHP_M[$t58]);
} while (false);
f2971(($l3 + 32) & 0xFFFFFFFF, $l5);
$t59 = $l3 + 36; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = (__s32($l2) <= __s32(4294965248));
if ($t60) { break 2; }
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
$t61 = (__s32($l2) < __s32(1));
if ($t61) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
break 2;
} while (false);
$l7 = ($l3 + 40) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t62 = $l2;
if ($t62) { break 1; }
$t63 = $l3 + 40; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$l2 = ord($__astroPHP_M[$t63]);
$t64 = ($l2 > 4);
if ($t64) { break 4; }
$l5 = (($l2 < 2)) ? 2 : 1;
break 2;
} while (false);
$l5 = 60;
$l2 = (0 - $l2) & 0xFFFFFFFF;
$t65 = ($l2 >= 19);
if ($t65) { break 1; }
$t66 = $l2 + 1142248; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$l5 = ord($__astroPHP_M[$t66]);
} while (false);
f2970(($l3 + 32) & 0xFFFFFFFF, $l5);
do {
$t67 = $l3 + 36; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l2 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = (__s32($l2) <= __s32(2047));
if ($t68) { break 1; }
$l6 = 2047;
break 4;
} while (false);
$l1 = ($l1 - $l5) & 0xFFFFFFFF;
$t69 = (__s32($l2) < __s32(1));
if ($t69) { continue 1; }
break;
}
} while (false);
do {
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t70 = (__s32($l2) > __s32(4294966273));
if ($t70) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = (4294966274 - $l2) & 0xFFFFFFFF;
$l1 = (($l1 < 60)) ? $l1 : 60;
f2971(($l3 + 32) & 0xFFFFFFFF, $l1);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$t71 = ($l2 < 4294966274);
if ($t71) { continue 1; }
break;
}
} while (false);
$t72 = (__s32((($l2 + 1023) & 0xFFFFFFFF)) > __s32(2046));
if ($t72) { break 1; }
f2970(($l3 + 32) & 0xFFFFFFFF, 53);
do {
do {
do {
do {
do {
do {
$t73 = $l3 + 32; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l5 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l5 === 0);
if ($t74) { break 1; }
$t75 = $l3 + 36; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l8 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = (__s32($l8) < __s32(0));
if ($t76) { break 1; }
$t77 = ($l8 > 18);
if ($t77) { break 5; }
do {
$t78 = $l8;
if ($t78) { break 1; }
$l13 = 0;
break 5;
} while (false);
do {
$t79 = ($l8 !== 1);
if ($t79) { break 1; }
$l1 = 0;
$l13 = 0;
break 4;
} while (false);
$l9 = $l8 & 1;
$l10 = $l8 & 30;
$l11 = 0;
$l13 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = __mul64($l13, 10);
do {
$l1 = $l11;
$t80 = ($l1 >= $l5);
if ($t80) { break 1; }
$t81 = (((((($l3 + 32) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$l13 = __add64($l13, (ord($__astroPHP_M[$t81])));
} while (false);
$l13 = __mul64($l13, 10);
do {
$l11 = ($l1 + 1) & 0xFFFFFFFF;
$t82 = ($l11 >= $l5);
if ($t82) { break 1; }
$t83 = (((((($l3 + 32) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$l13 = __add64($l13, (ord($__astroPHP_M[$t83])));
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t84 = ($l11 === $l10);
if ($t84) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l2 + 1022) & 0xFFFFFFFF;
break 6;
} while (false);
$t85 = ($l9 === 0);
if ($t85) { break 2; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$l13 = __mul64($l13, 10);
$t86 = ($l1 >= $l5);
if ($t86) { break 1; }
$t87 = (($l7 + $l1) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$l13 = __add64($l13, (ord($__astroPHP_M[$t87])));
} while (false);
do {
$t88 = ($l8 >= $l5);
if ($t88) { break 1; }
$l11 = ($l7 + $l8) & 0xFFFFFFFF;
$t89 = $l11; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l1 = ord($__astroPHP_M[$t89]);
do {
do {
do {
$t90 = ((($l8 + 1) & 0xFFFFFFFF) !== $l5);
if ($t90) { break 1; }
$t91 = (($l1 & 255) === 5);
if ($t91) { break 2; }
} while (false);
$t92 = (($l1 & 255) > 4);
if ($t92) { break 2; }
break 3;
} while (false);
$t93 = $l3 + 808; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$t94 = ord($__astroPHP_M[$t93]);
if ($t94) { break 1; }
$t95 = ($l8 === 0);
if ($t95) { break 2; }
$t96 = (($l11 + 4294967295) & 0xFFFFFFFF); if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$t97 = (((ord($__astroPHP_M[$t96])) & 1) === 0);
if ($t97) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
} while (false);
$t98 = __ltu64($l13, 9007199254740992);
if ($t98) { break 2; }
} while (false);
f2971(($l3 + 32) & 0xFFFFFFFF, 1);
$t99 = f2972(($l3 + 32) & 0xFFFFFFFF);
$l13 = $t99;
$t100 = (__s32((($l2 + 1024) & 0xFFFFFFFF)) > __s32(2046));
if ($t100) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
$l12 = $l13 & 4503599627370495;
$l6 = (((__ltu64($l13, 4503599627370496)) ? 1022 : 1023) + $l2) & 0xFFFFFFFF;
} while (false);
$t101 = $l0; $t102 = 0; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255);
$l15 = unpack('e', pack('q', (($l6 << (52 & 63)) | $l12)))[1];
$t103 = $l0 + 8; $t104 = (($l4 === 45)) ? (-$l15) : $l15; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__stb($__astroPHP_M, $t103, pack('e', $t104));
} while (false);
$__astroPHP_G0 = ($l3 + 816) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3013($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; $t6 = ($l2 + 8) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = (163 << (32 & 63)) | ((($l2 + 8) & 0xFFFFFFFF)); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l2 + 16; $t10 = (164 << (32 & 63)) | ((($l2 + 12) & 0xFFFFFFFF)); if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = f2956(unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1], 1060829, ($l2 + 16) & 0xFFFFFFFF);
$l0 = $t13;
break 4;
} while (false);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l0 = ord($__astroPHP_M[$t15]);
$t16 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1159680; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 1159636; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (unpack('V', $__astroPHP_M, $t18)[1]) + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
global $__astroPHP_T;
$t20 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t19)[1]])(unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t16)[1], ord($__astroPHP_M[$t17]));
$l0 = $t20;
break 3;
} while (false);
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l0 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = f2979($l1, unpack('V', $__astroPHP_M, $t22)[1], unpack('V', $__astroPHP_M, $t23)[1]);
$l0 = $t24;
break 2;
} while (false);
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l0 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (unpack('V', $__astroPHP_M, $t27)[1]) + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
global $__astroPHP_T;
$t29 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t28)[1]])(unpack('V', $__astroPHP_M, $t26)[1], $l1);
$l0 = $t29;
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3014($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = 0 + 1160340; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
global $__astroPHP_T;
$t4 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t3)[1]])(unpack('V', $__astroPHP_M, $t1)[1], $l1);
return $t4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3015($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = ((($l3 & 15) + 1142216) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (((((($l2 + 14) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t3 = ord($__astroPHP_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 >> (4 & 31)) & 15;
$t4 = $l3;
if ($t4) { continue 1; }
break;
}
$t5 = f2973($l1, 1, 1159568, 2, ((((($l2 + 14) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3016($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = ($l3 & 15) + 1159570; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t3 = ord($__astroPHP_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 >> (4 & 31);
$t4 = $l3;
if ($t4) { continue 1; }
break;
}
$t5 = f2973($l1, 1, 1159568, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3017($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 4294967295;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((unpack('V', $__astroPHP_M, $t0)[1]) === $l2);
if ($t2) { break 1; }
$t3 = $l0; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = (($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3018($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2979($l2, $l0, $l1);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3019($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 11; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (ord($__astroPHP_M[$t1])) & 24;
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = (unpack('V', $__astroPHP_M, $t4)[1]) + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
global $__astroPHP_T;
$t6 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t5)[1]])(unpack('V', $__astroPHP_M, $t3)[1], $l0);
$l0 = $t6;
break 2;
} while (false);
$t7 = $l2 + 12; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = ($l0 < 128);
if ($t9) { break 1; }
$l3 = ($l0 & 63) | 4294967168;
$l4 = $l0 >> (6 & 31);
do {
$t10 = ($l0 >= 2048);
if ($t10) { break 1; }
$t11 = $l2 + 13; $t12 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 12; $t14 = $l4 | 192; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$l0 = 2;
break 3;
} while (false);
$l5 = $l0 >> (12 & 31);
$l4 = ($l4 & 63) | 4294967168;
do {
$t15 = ($l0 > 65535);
if ($t15) { break 1; }
$t16 = $l2 + 14; $t17 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l2 + 13; $t19 = $l4; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l2 + 12; $t21 = $l5 | 224; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$l0 = 3;
break 3;
} while (false);
$t22 = $l2 + 15; $t23 = $l3; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l2 + 14; $t25 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l2 + 13; $t27 = ($l5 & 63) | 4294967168; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l2 + 12; $t29 = ($l0 >> (18 & 31)) | 4294967280; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$l0 = 4;
break 2;
} while (false);
$t30 = $l2 + 12; $t31 = $l0; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$l0 = 1;
} while (false);
$t32 = f2979($l1, ($l2 + 12) & 0xFFFFFFFF, $l0);
$l0 = $t32;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3020($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3021($l0) {
\AstroPHP\Internal\Budget::enter();
try {
return 43;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3022($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2956($l0, 1142288, $l1, $l2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3023($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = ($l4 !== $l5);
if ($t3) { break 2; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t4 = ($l2 === 0);
if ($t4) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l4 - $l5) & 0xFFFFFFFF;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3024($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
do {
do {
do {
do {
$l1 = unpack('q', pack('e', $l0))[1];
$t0 = ($l1 < 4503599627370496);
if ($t0) { break 1; }
$t1 = __ltu64(9218868437227405311, $l1);
if ($t1) { break 4; }
$l3 = 4294966273;
do {
$l2 = __shru64($l1, 32);
$t2 = ($l2 === 1072693248);
if ($t2) { break 1; }
$l4 = ($l2 & 0xFFFFFFFF);
break 3;
} while (false);
$l4 = 1072693248;
$t3 = ($l1 & 0xFFFFFFFF);
if ($t3) { break 2; }
$s0 = 0.0;
return $s0;
} while (false);
do {
$t4 = ($l0 != (0.0));
if ($t4) { break 1; }
$s0 = -INF;
return $s0;
} while (false);
$t5 = ($l1 < 0);
if ($t5) { break 2; }
$l1 = unpack('q', pack('e', ($l0 * (18014398509481984.0))))[1];
$l4 = ((__shru64($l1, 32)) & 0xFFFFFFFF);
$l3 = 4294966219;
} while (false);
$l4 = ($l4 + 614242) & 0xFFFFFFFF;
$l0 = (unpack('e', pack('q', (((((($l4 & 1048575) + 1072079006) & 0xFFFFFFFF)) << (32 & 63)) | ($l1 & 4294967295))))[1]) + (-1.0);
$l5 = $l0 * ($l0 * (0.5));
$l6 = unpack('e', pack('q', ((unpack('q', pack('e', ($l0 - $l5)))[1]) & -4294967296)))[1];
$l7 = $l6 * (1.4426950407214463);
$l8 = (float)__s32(((($l4 >> (20 & 31)) + $l3) & 0xFFFFFFFF));
$l9 = $l7 + $l8;
$t6 = ($l0 - $l6) - $l5;
$l0 = __fdiv($l0, ($l0 + (2.0)));
$t7 = $l7 + ($l8 - $l9);
$l7 = $l0 * $l0;
$t8 = $l0;
$l0 = $l7 * $l7;
$l0 = $t6 + ($t8 * ($l5 + (($l0 * (($l0 * (($l0 * (0.15313837699209373)) + (0.22222198432149784))) + (0.3999999999940942))) + ($l7 * (($l0 * (($l0 * (($l0 * (0.14798198605116586)) + (0.1818357216161805))) + (0.2857142874366239))) + (0.6666666666666735))))));
$s0 = $l9 + ($t7 + (($l0 * (1.4426950407214463)) + (($l0 + $l6) * (1.6751713164886512E-10))));
return $s0;
} while (false);
$l0 = __fdiv(($l0 - $l0), (0.0));
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3025($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f3024($l0);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

