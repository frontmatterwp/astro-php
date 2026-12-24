<?php
namespace AstroPHP\Internal\Generated;
function f2969($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l6 = 1;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 5; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l7 = ord($__astroPHP_M[$t2]);
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l8 + 10; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (ord($__astroPHP_M[$t4])) & 128;
if ($t5) { break 1; }
$l6 = 1;
$t6 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = $l7 & 1;
$t7 = $l8 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]) + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
global $__astroPHP_T;
$t9 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t8)[1]])(unpack('V', $__astroPHP_M, $t6)[1], ($l7) ? 1142271 : 1142268, ($l7) ? 2 : 3);
$t10 = $t9;
if ($t10) { break 2; }
$t11 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l8 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = (unpack('V', $__astroPHP_M, $t12)[1]) + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
global $__astroPHP_T;
$t14 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t13)[1]])(unpack('V', $__astroPHP_M, $t11)[1], $l1, $l2);
$t15 = $t14;
if ($t15) { break 2; }
$t16 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l8 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
global $__astroPHP_T;
$t19 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t18)[1]])(unpack('V', $__astroPHP_M, $t16)[1], 1142273, 2);
$t20 = $t19;
if ($t20) { break 2; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
global $__astroPHP_T;
$t22 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t21)[1]])($l3, $l8);
$l6 = $t22;
break 2;
} while (false);
$l6 = 1;
do {
$t23 = $l7 & 1;
if ($t23) { break 1; }
$t24 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l8 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (unpack('V', $__astroPHP_M, $t25)[1]) + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
global $__astroPHP_T;
$t27 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t26)[1]])(unpack('V', $__astroPHP_M, $t24)[1], 1142275, 3);
$t28 = $t27;
if ($t28) { break 2; }
} while (false);
$l6 = 1;
$t29 = $l5 + 15; $t30 = 1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l5 + 20; $t32 = 1142288; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l5; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l8 + 8; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l5 + 24; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l5 + 8; $t40 = ($l5 + 15) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 16; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = f2968($l5, $l1, $l2);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = f2968($l5, 1142273, 2);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = $l4 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
global $__astroPHP_T;
$t48 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t47)[1]])($l3, ($l5 + 16) & 0xFFFFFFFF);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l5 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l5 + 20; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = (unpack('V', $__astroPHP_M, $t51)[1]) + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
global $__astroPHP_T;
$t53 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t52)[1]])(unpack('V', $__astroPHP_M, $t50)[1], 1142278, 2);
$l6 = $t53;
} while (false);
$t54 = $l0 + 5; $t55 = 1; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l0 + 4; $t57 = $l6; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2970($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = $l1 & 63;
$l1 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 1147320; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l4 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8));
$l5 = $l4 >> (11 & 31);
do {
$t3 = $l1 + 1147322; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l1 = ((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) & 2047;
$l6 = $l4 & 2047;
$t4 = ((($l1 - $l6) & 0xFFFFFFFF) === 0);
if ($t4) { break 1; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = ($l6 - $l1) & 0xFFFFFFFF;
$l1 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = ($l6 + $l1) & 0xFFFFFFFF;
$t5 = ($l4 === 1308);
if ($t5) { break 4; }
$t6 = ($l2 === $l1);
if ($t6) { break 2; }
$t7 = ($l1 === 768);
if ($t7) { break 3; }
do {
$t8 = (($l7 + $l1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l9 = ord($__astroPHP_M[$t8]);
$t9 = (($l4 + 1147450) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l4 = ord($__astroPHP_M[$t9]);
$t10 = ($l9 !== ($l4 & 255));
if ($t10) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t11 = ((($l8 + $l1) & 0xFFFFFFFF) === 0);
if ($t11) { break 5; }
continue 2;
} while (false);
break;
}
$l5 = ($l5 - ((int)(($l9 < ($l4 & 255))))) & 0xFFFFFFFF;
break 3;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
f2967(768, 768, 1148760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l0 + 7) & 0xFFFFFFFF;
$l2 = ($l4 + $l5) & 0xFFFFFFFF;
$l10 = $l3;
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t12 = ((($l1 + 1) & 0xFFFFFFFF) >= 769);
if ($t12) { break 1; }
$t13 = (((($l4 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l12 = __add64(((ord($__astroPHP_M[$t13])) << ($l10 & 63)), $l11);
$l11 = __divu64($l12, 10);
$l13 = __add64($l12, (__mul64($l11, -10)));
$t14 = ((($l5 + $l1) & 0xFFFFFFFF) < 768);
if ($t14) { break 2; }
$t15 = ($l13 === 0);
if ($t15) { break 3; }
$t16 = $l0 + 776; $t17 = 1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
break 3;
} while (false);
f2967($l1, 768, 1142328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = (((($l2 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t19 = $l13; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t20 = ($l1 !== 4294967295);
if ($t20) { continue 1; }
break;
}
do {
$t21 = __ltu64($l12, 10);
if ($t21) { break 1; }
$l1 = ($l5 + 7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l11;
$l11 = __divu64($l12, 10);
$l13 = __add64($l12, (__mul64($l11, -10)));
do {
do {
$t22 = ((($l1 + 4294967288) & 0xFFFFFFFF) < 768);
if ($t22) { break 1; }
$t23 = ($l13 === 0);
if ($t23) { break 2; }
$t24 = $l0 + 776; $t25 = 1; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
break 2;
} while (false);
$t26 = (($l0 + $l1) & 0xFFFFFFFF); $t27 = $l13; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t28 = !__ltu64($l12, 10);
if ($t28) { continue 1; }
break;
}
} while (false);
$t29 = $l0 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 4; $t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) + $l5) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l5 = ((unpack('V', $__astroPHP_M, $t32)[1]) + $l5) & 0xFFFFFFFF;
$l1 = (($l5 < 768)) ? $l5 : 768;
$t33 = $l0; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = ($l5 === 0);
if ($t35) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t36 = ($l1 > 768);
if ($t36) { break 1; }
$t37 = (((($l0 + $l1) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) === 0);
if ($t38) { break 2; }
break 4;
} while (false);
f2967(($l1 + 4294967295) & 0xFFFFFFFF, 768, 1142312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t39 = $l0; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1;
if ($t41) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2971($l0, $l1) {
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
$l12 = 0;
$l2 = ($l1 & 63);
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
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l6;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l1 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 === 768);
if ($t2) { break 7; }
$l8 = ($l0 + $l1) & 0xFFFFFFFF;
$t3 = (($l8 + 8) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = __add64((__mul64($l3, 10)), (ord($__astroPHP_M[$t3])));
$t4 = (((int)(((__shru64($l3, $l2)) === 0))) === 0);
if ($t4) { break 3; }
$t5 = ($l7 === $l1);
if ($t5) { break 2; }
$t6 = (($l8 + 9) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = __add64((__mul64($l3, 10)), (ord($__astroPHP_M[$t6])));
$t7 = ((__shru64($l3, $l2)) !== 0);
if ($t7) { break 5; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$t8 = ($l6 !== $l1);
if ($t8) { continue 1; }
break;
}
} while (false);
$t9 = ($l3 === 0);
if ($t9) { break 8; }
$t10 = ((__shru64($l3, $l2)) === 0);
if ($t10) { break 2; }
$l7 = $l6;
break 4;
} while (false);
$l7 = ($l1 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l7 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l3 = __mul64($l3, 10);
$t11 = ((__shru64($l3, $l2)) === 0);
if ($t11) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = ((((unpack('V', $__astroPHP_M, $t12)[1]) - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t13 = $l0 + 4; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
$t15 = (__s32($l1) < __s32(4294965249));
if ($t15) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = (-1 << ($l2 & 63)) ^ -1;
$l8 = 0;
do {
$t16 = ($l6 <= $l7);
if ($t16) { break 1; }
$l1 = 0;
$l8 = (768 - $l7) & 0xFFFFFFFF;
$l10 = (($l8 > 768)) ? 0 : $l8;
$l11 = ($l7 - $l6) & 0xFFFFFFFF;
$l12 = ($l9 + $l7) & 0xFFFFFFFF;
$l8 = ($l6 - $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = ($l10 === $l1);
if ($t17) { break 6; }
$t18 = (($l12 + $l1) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l5 = ord($__astroPHP_M[$t18]);
$t19 = (($l9 + $l1) & 0xFFFFFFFF); $t20 = __shru64($l3, $l2); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$l3 = __add64($l5, (__mul64(($l3 & $l4), 10)));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t21 = ($l11 + $l1) & 0xFFFFFFFF;
if ($t21) { continue 1; }
break;
}
} while (false);
$t22 = ($l3 === 0);
if ($t22) { break 5; }
break 2;
} while (false);
$t23 = $l0 + 776; $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
break 5;
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
$l3 = __mul64(($l5 & $l4), 10);
$l1 = ((__shru64($l5, $l2)) & 0xFFFFFFFF);
do {
do {
$t27 = ($l8 < 768);
if ($t27) { break 1; }
$t28 = (($l1 & 255) === 0);
if ($t28) { break 2; }
$t29 = $l0 + 776; $t30 = 1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
break 2;
} while (false);
$t31 = (($l9 + $l8) & 0xFFFFFFFF); $t32 = $l1; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
} while (false);
$t33 = ($l3 === 0);
if ($t33) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(768, 768, 1142344);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(($l7 + $l1) & 0xFFFFFFFF, 768, 1142360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l0; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = ($l8 === 0);
if ($t36) { break 1; }
$l1 = ($l8 + 7) & 0xFFFFFFFF;
$l8 = (int)(($l8 > 768));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t37 = $l8;
if ($t37) { break 2; }
$t38 = (($l0 + $l1) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ord($__astroPHP_M[$t38]);
if ($t39) { break 3; }
$t40 = $l0; $t41 = ($l1 + 4294967288) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t42 = ($l1 === 7);
if ($t42) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(($l1 + 4294967288) & 0xFFFFFFFF, 768, 1142312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2972($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (__s32($l3) < __s32(0));
if ($t3) { break 1; }
$l1 = -1;
$t4 = ($l3 > 18);
if ($t4) { break 1; }
do {
do {
$t5 = $l3;
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t6 = ($l3 !== 1);
if ($t6) { break 1; }
$l4 = 0;
$l1 = 0;
break 2;
} while (false);
$l5 = $l3 & 1;
$l6 = $l3 & 30;
$l7 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = __mul64($l1, 10);
do {
$l4 = $l7;
$t7 = ($l4 >= $l2);
if ($t7) { break 1; }
$t8 = (((($l0 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l1 = __add64($l1, (ord($__astroPHP_M[$t8])));
} while (false);
$l1 = __mul64($l1, 10);
do {
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t9 = ($l7 >= $l2);
if ($t9) { break 1; }
$t10 = (((($l0 + $l4) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l1 = __add64($l1, (ord($__astroPHP_M[$t10])));
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t11 = ($l7 !== $l6);
if ($t11) { continue 1; }
break;
}
$t12 = ($l5 === 0);
if ($t12) { break 2; }
$l4 = ($l4 + 2) & 0xFFFFFFFF;
} while (false);
$l1 = __mul64($l1, 10);
$t13 = ($l4 >= $l2);
if ($t13) { break 1; }
$t14 = (((($l0 + 8) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l1 = __add64($l1, (ord($__astroPHP_M[$t14])));
} while (false);
$t15 = ($l3 >= $l2);
if ($t15) { break 1; }
$l7 = ($l0 + $l3) & 0xFFFFFFFF;
$t16 = $l7 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l4 = ord($__astroPHP_M[$t16]);
do {
do {
do {
$t17 = ((($l3 + 1) & 0xFFFFFFFF) !== $l2);
if ($t17) { break 1; }
$t18 = (($l4 & 255) === 5);
if ($t18) { break 2; }
} while (false);
$t19 = (($l4 & 255) > 4);
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = $l0 + 776; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ord($__astroPHP_M[$t20]);
if ($t21) { break 1; }
$t22 = ($l3 === 0);
if ($t22) { break 2; }
$t23 = (((($l7 + 8) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (((ord($__astroPHP_M[$t23])) & 1) === 0);
if ($t24) { break 2; }
} while (false);
$l1 = __add64($l1, 1);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2973($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$l8 = 45;
break 2;
} while (false);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$l1 = $l7 & 2097152;
$l8 = ($l1) ? 43 : 4294967295;
$l6 = (($l1 >> (21 & 31)) + $l5) & 0xFFFFFFFF;
} while (false);
do {
do {
$t3 = $l7 & 8388608;
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
do {
$t4 = ($l3 < 16);
if ($t4) { break 1; }
$t5 = f2974($l2, $l3);
$l1 = $t5;
break 2;
} while (false);
do {
$t6 = $l3;
if ($t6) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l9 = $l3 & 3;
$l10 = 0;
$l1 = 0;
do {
$t7 = ($l3 < 4);
if ($t7) { break 1; }
$l11 = $l3 & 12;
$l10 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = ($l2 + $l10) & 0xFFFFFFFF;
$t8 = $l12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (($l12 + 1) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (($l12 + 2) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = (($l12 + 3) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l1 = ((((((($l1 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t8])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t10])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t11])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$t12 = ($l11 !== $l10);
if ($t12) { continue 1; }
break;
}
$t13 = ($l9 === 0);
if ($t13) { break 2; }
} while (false);
$l12 = ($l2 + $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t14 = $l12; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t15 = $l9;
if ($t15) { continue 1; }
break;
}
} while (false);
$l6 = ($l1 + $l6) & 0xFFFFFFFF;
} while (false);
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
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 2 > $__astroPHP_N) __oob($t16);
$l12 = (ord($__astroPHP_M[$t16]) | (ord($__astroPHP_M[$t16 + 1]) << 8));
$t17 = ($l6 >= $l12);
if ($t17) { break 1; }
$t18 = $l7 & 16777216;
if ($t18) { break 5; }
$l13 = ($l12 - $l6) & 0xFFFFFFFF;
$l6 = 0;
$t19 = ($l7 >> (29 & 31)) & 3;
if ($t19 === 0) { break 4; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 2; } else { break 4; }
} while (false);
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l12 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = f2975($l1, $l12, $l8, $l2, $l3);
$t23 = ($t22 === 0);
if ($t23) { break 8; }
$s0 = 1;
return $s0;
} while (false);
$l6 = $l13;
break 2;
} while (false);
$l6 = ($l13 & 65534) >> (1 & 31);
} while (false);
$l9 = $l7 & 2097151;
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l11 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l12 = unpack('V', $__astroPHP_M, $t25)[1];
$l10 = $l6 & 65535;
$t26 = ($l10 === 0);
if ($t26) { break 2; }
$t27 = $l11 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l0 = unpack('V', $__astroPHP_M, $t27)[1];
$l1 = 0;
$l7 = 1;
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t28 = ($__astroPHP_T[$l0])($l12, $l9);
$t29 = $t28;
if ($t29) { break 7; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = (($l1 & 65535) >= $l10);
if ($t30) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l14 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l0 + 8; $t33 = ((($l14 & 0xFFFFFFFF)) & 2682257408) | 536870960; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = 1;
$t34 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l9 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l0 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l11 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = f2975($l9, $l11, $l8, $l2, $l3);
$t37 = $t36;
if ($t37) { break 5; }
$t38 = ($l12 === ($l6 & 65535));
if ($t38) { break 3; }
$t39 = $l11 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l10 = unpack('V', $__astroPHP_M, $t39)[1];
$l1 = 0;
$l12 = (($l12 - $l6) & 0xFFFFFFFF) & 65535;
break 2;
} while (false);
$l7 = 1;
$t40 = f2975($l12, $l11, $l8, $l2, $l3);
$t41 = $t40;
if ($t41) { break 4; }
$t42 = $l11 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
global $__astroPHP_T;
$t43 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t42)[1]])($l12, $l4, $l5);
$t44 = $t43;
if ($t44) { break 4; }
do {
$t45 = (($l13 & 65535) !== ($l6 & 65535));
if ($t45) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t46 = $l11 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l10 = unpack('V', $__astroPHP_M, $t46)[1];
$l1 = 0;
$l0 = (($l13 - $l6) & 0xFFFFFFFF) & 65535;
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t47 = ($__astroPHP_T[$l10])($l12, $l9);
$l7 = $t47;
$t48 = $l7;
if ($t48) { break 5; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t49 = (($l1 & 65535) < $l0);
if ($t49) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t50 = ($__astroPHP_T[$l10])($l9, 48);
$t51 = $t50;
if ($t51) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t52 = (($l1 & 65535) >= $l12);
if ($t52) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t53 = $l11 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
global $__astroPHP_T;
$t54 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t53)[1]])($l9, $l4, $l5);
$t55 = $t54;
if ($t55) { break 2; }
$t56 = $l0 + 8; $t57 = $l14; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$s0 = 0;
return $s0;
} while (false);
$t58 = $l12 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
global $__astroPHP_T;
$t59 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t58)[1]])($l1, $l4, $l5);
$l7 = $t59;
} while (false);
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2974($l0, $l1) {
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
do {
do {
$l2 = (($l0 + 3) & 0xFFFFFFFF) & 4294967292;
$l3 = ($l2 - $l0) & 0xFFFFFFFF;
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$l4 = ($l1 - $l3) & 0xFFFFFFFF;
$l5 = $l4 >> (2 & 31);
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l6 = $l4 & 3;
$l7 = 0;
$l1 = 0;
do {
$t2 = ($l2 === $l0);
if ($t2) { break 1; }
$l8 = 0;
$l1 = 0;
do {
$l9 = ($l0 - $l2) & 0xFFFFFFFF;
$t3 = ($l9 > 4294967292);
if ($t3) { break 1; }
$l8 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (($l2 + 1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (($l2 + 2) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (($l2 + 3) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l1 = ((((((($l1 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t4])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t6])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t7])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t8 = $l8;
if ($t8) { continue 1; }
break;
}
} while (false);
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t10 = $l9;
if ($t10) { continue 1; }
break;
}
} while (false);
$l9 = ($l0 + $l3) & 0xFFFFFFFF;
do {
$t11 = ($l6 === 0);
if ($t11) { break 1; }
$l2 = ($l9 + ($l4 & 2147483644)) & 0xFFFFFFFF;
$t12 = $l2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l7 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t12])))) > __s32(4294967231)));
$t13 = ($l6 === 1);
if ($t13) { break 1; }
$t14 = $l2 + 1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l7 = ($l7 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$t15 = ($l6 === 2);
if ($t15) { break 1; }
$t16 = $l2 + 2; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l7 = ($l7 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t16])))) > __s32(4294967231))))) & 0xFFFFFFFF;
} while (false);
$l8 = ($l7 + $l1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l9;
$t17 = ($l5 === 0);
if ($t17) { break 3; }
$l7 = (($l5 < 192)) ? $l5 : 192;
$l6 = $l7 & 3;
do {
do {
$l4 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l1 = $l4 & 1008;
$t18 = $l1;
if ($t18) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l0 = ($l3 + $l1) & 0xFFFFFFFF;
$l2 = 0;
$l1 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t19 = (($l1 + 12) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l9 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = (($l1 + 8) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__astroPHP_M, $t20)[1];
$t22 = (($l1 + 4) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__astroPHP_M, $t24)[1];
$l2 = ($t21 + (($t23 + (($t25 + (((((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009) + $l2) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$t26 = ($l1 !== $l0);
if ($t26) { continue 1; }
break;
}
} while (false);
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$l9 = ($l3 + $l4) & 0xFFFFFFFF;
$l8 = (((__mul32((((($l2 >> (8 & 31)) & 16711935) + ($l2 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l8) & 0xFFFFFFFF;
$t27 = ($l6 === 0);
if ($t27) { continue 1; }
break;
}
$l2 = ($l3 + ((($l7 & 252) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$l1 = ((($l1 ^ 4294967295) >> (7 & 31)) | ($l1 >> (6 & 31))) & 16843009;
do {
$t29 = ($l6 === 1);
if ($t29) { break 1; }
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l9 = unpack('V', $__astroPHP_M, $t30)[1];
$l1 = ((((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009) + $l1) & 0xFFFFFFFF;
$t31 = ($l6 === 2);
if ($t31) { break 1; }
$t32 = $l2 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
$l1 = ((((($l2 ^ 4294967295) >> (7 & 31)) | ($l2 >> (6 & 31))) & 16843009) + $l1) & 0xFFFFFFFF;
} while (false);
$l8 = (((__mul32((((($l1 >> (8 & 31)) & 459007) + ($l1 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l8) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t33 = $l1;
if ($t33) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = $l1 & 3;
$l9 = 0;
$l8 = 0;
do {
$t34 = ($l1 < 4);
if ($t34) { break 1; }
$l5 = $l1 & 4294967292;
$l8 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l0 + $l9) & 0xFFFFFFFF;
$t35 = $l1; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (($l1 + 1) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$t37 = (($l1 + 2) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = (($l1 + 3) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l8 = ((((((($l8 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t35])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t36])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t37])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t38])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t39 = ($l5 !== $l9);
if ($t39) { continue 1; }
break;
}
$t40 = ($l2 === 0);
if ($t40) { break 2; }
} while (false);
$l1 = ($l0 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t41 = $l1; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l8 = ($l8 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t41])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t42 = $l2;
if ($t42) { continue 1; }
break;
}
} while (false);
return $l8;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2975($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 === 4294967295);
if ($t0) { break 1; }
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
global $__astroPHP_T;
$t2 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t1)[1]])($l0, $l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
global $__astroPHP_T;
$t6 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t5)[1]])($l0, $l3, $l4);
return $t6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2976($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l6 = 1;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l8 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l9 = unpack('V', $__astroPHP_M, $t2)[1];
global $__astroPHP_T;
$t3 = ($__astroPHP_T[$l9])($l7, $l1, $l2);
$t4 = $t3;
if ($t4) { break 1; }
do {
do {
$t5 = $l0 + 10; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (ord($__astroPHP_M[$t5])) & 128;
if ($t6) { break 1; }
$l6 = 1;
global $__astroPHP_T;
$t7 = ($__astroPHP_T[$l9])($l7, 1142281, 1);
$t8 = $t7;
if ($t8) { break 3; }
$t9 = $l4 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
global $__astroPHP_T;
$t10 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t9)[1]])($l3, $l0);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
break 3;
} while (false);
global $__astroPHP_T;
$t12 = ($__astroPHP_T[$l9])($l7, 1142282, 2);
$t13 = $t12;
if ($t13) { break 2; }
$l6 = 1;
$t14 = $l5 + 15; $t15 = 1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l5 + 4; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 20; $t21 = 1142288; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l5 + 24; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l5 + 8; $t26 = ($l5 + 15) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 16; $t28 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
global $__astroPHP_T;
$t30 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t29)[1]])($l3, ($l5 + 16) & 0xFFFFFFFF);
$t31 = $t30;
if ($t31) { break 2; }
$t32 = $l5 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l5 + 20; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (unpack('V', $__astroPHP_M, $t33)[1]) + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
global $__astroPHP_T;
$t35 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t34)[1]])(unpack('V', $__astroPHP_M, $t32)[1], 1142278, 2);
$t36 = $t35;
if ($t36) { break 2; }
} while (false);
do {
$t37 = $l2;
if ($t37) { break 1; }
$t38 = $l0 + 10; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (ord($__astroPHP_M[$t38])) & 128;
if ($t39) { break 1; }
$l6 = 1;
$t40 = $l0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = (unpack('V', $__astroPHP_M, $t41)[1]) + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
global $__astroPHP_T;
$t43 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t42)[1]])(unpack('V', $__astroPHP_M, $t40)[1], 1142284, 1);
$t44 = $t43;
if ($t44) { break 2; }
} while (false);
$t45 = $l0; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = (unpack('V', $__astroPHP_M, $t46)[1]) + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
global $__astroPHP_T;
$t48 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t47)[1]])(unpack('V', $__astroPHP_M, $t45)[1], 1142280, 1);
$l6 = $t48;
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2977($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
global $__astroPHP_T;
$t3 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t2)[1]])(unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l7 + 13; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l7 + 12; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l7 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f2969(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$l6 = $t10;
$t11 = $l7 + 13; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = ord($__astroPHP_M[$t11]);
$t12 = $l7 + 12; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l1 = ord($__astroPHP_M[$t12]);
$l0 = $l2 | $l1;
do {
$t13 = ($l2 !== 1);
if ($t13) { break 1; }
$t14 = $l1 & 1;
if ($t14) { break 1; }
do {
$t15 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l0 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 10; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (ord($__astroPHP_M[$t16])) & 128;
if ($t17) { break 1; }
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (unpack('V', $__astroPHP_M, $t19)[1]) + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
global $__astroPHP_T;
$t21 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t20)[1]])(unpack('V', $__astroPHP_M, $t18)[1], 1142285, 2);
$l0 = $t21;
break 2;
} while (false);
$t22 = $l0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (unpack('V', $__astroPHP_M, $t23)[1]) + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
global $__astroPHP_T;
$t25 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t24)[1]])(unpack('V', $__astroPHP_M, $t22)[1], 1142267, 1);
$l0 = $t25;
} while (false);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2978($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l11 = 0;
$l11 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l11;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
global $__astroPHP_T;
$t3 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t2)[1]])(unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l11 + 13; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l11 + 12; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l11 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f2969(($l11 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t11 = f2969($t10, $l7, $l8, $l9, $l10);
$l10 = $t11;
$t12 = $l11 + 13; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l2 = ord($__astroPHP_M[$t12]);
$t13 = $l11 + 12; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l1 = ord($__astroPHP_M[$t13]);
$l0 = $l2 | $l1;
do {
$t14 = ($l2 !== 1);
if ($t14) { break 1; }
$t15 = $l1 & 1;
if ($t15) { break 1; }
do {
$t16 = $l10; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0 + 10; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (ord($__astroPHP_M[$t17])) & 128;
if ($t18) { break 1; }
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (unpack('V', $__astroPHP_M, $t20)[1]) + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
global $__astroPHP_T;
$t22 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t21)[1]])(unpack('V', $__astroPHP_M, $t19)[1], 1142285, 2);
$l0 = $t22;
break 2;
} while (false);
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]) + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
global $__astroPHP_T;
$t26 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t25)[1]])(unpack('V', $__astroPHP_M, $t23)[1], 1142267, 1);
$l0 = $t26;
} while (false);
$__astroPHP_G0 = ($l11 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2979($l0, $l1, $l2) {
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
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = (($l3 & 402653184) === 0);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
$t2 = (($l3 & 268435456) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 14; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l4 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8));
$t4 = $l4;
if ($t4) { break 2; }
$l2 = 0;
break 3;
} while (false);
do {
$t5 = ($l2 < 16);
if ($t5) { break 1; }
$t6 = f2974($l1, $l2);
$l5 = $t6;
break 5;
} while (false);
do {
$t7 = $l2;
if ($t7) { break 1; }
$l5 = 0;
break 5;
} while (false);
$l6 = $l2 & 3;
$l7 = 0;
$l5 = 0;
do {
$t8 = ($l2 < 4);
if ($t8) { break 1; }
$l4 = $l2 & 12;
$l5 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t9 = $l8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (($l8 + 1) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = (($l8 + 2) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (($l8 + 3) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l5 = ((((((($l5 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t10])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t11])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t12])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t13 = ($l4 !== $l7);
if ($t13) { continue 1; }
break;
}
$t14 = ($l6 === 0);
if ($t14) { break 5; }
} while (false);
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = $l8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l5 = ($l5 + ((int)((__s32((__s8_32(ord($__astroPHP_M[$t15])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t16 = $l6;
if ($t16) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + $l2) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l1;
$l6 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l8;
$t17 = ($l5 === $l7);
if ($t17) { break 3; }
do {
do {
$t18 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l8 = __s8_32(ord($__astroPHP_M[$t18]));
$t19 = (__s32($l8) <= __s32(4294967295));
if ($t19) { break 1; }
$l8 = ($l5 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t20 = ($l8 >= 4294967264);
if ($t20) { break 1; }
$l8 = ($l5 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l5 + ((($l8 > 4294967279)) ? 4 : 3)) & 0xFFFFFFFF;
} while (false);
$l2 = ((($l8 - $l5) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t21 = $l6;
if ($t21) { continue 1; }
break;
}
} while (false);
$l6 = 0;
} while (false);
$l5 = ($l4 - $l6) & 0xFFFFFFFF;
} while (false);
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$l8 = (ord($__astroPHP_M[$t22]) | (ord($__astroPHP_M[$t22 + 1]) << 8));
$t23 = ($l5 >= $l8);
if ($t23) { break 1; }
$l9 = ($l8 - $l5) & 0xFFFFFFFF;
$l4 = 0;
do {
do {
do {
$t24 = ($l3 >> (29 & 31)) & 3;
if ($t24 === 0) { break 3; } elseif ($t24 === 1) { break 1; } elseif ($t24 === 2) { break 2; } elseif ($t24 === 3) { break 3; } else { break 3; }
} while (false);
$l4 = $l9;
break 2;
} while (false);
$l4 = ($l9 & 65534) >> (1 & 31);
} while (false);
$l6 = $l3 & 2097151;
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l10 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l8 = unpack('V', $__astroPHP_M, $t26)[1];
do {
$l7 = $l4 & 65535;
$t27 = ($l7 === 0);
if ($t27) { break 1; }
$t28 = $l10 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$l5 = 0;
$l0 = 1;
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t29 = ($__astroPHP_T[$l3])($l8, $l6);
$t30 = $t29;
if ($t30) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t31 = (($l5 & 65535) < $l7);
if ($t31) { continue 1; }
break;
}
} while (false);
do {
$t32 = $l10 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
global $__astroPHP_T;
$t33 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t32)[1]])($l8, $l1, $l2);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t35 = (($l9 & 65535) !== ($l4 & 65535));
if ($t35) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t36 = $l10 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = unpack('V', $__astroPHP_M, $t36)[1];
$l5 = 0;
$l7 = (($l9 - $l4) & 0xFFFFFFFF) & 65535;
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t37 = ($__astroPHP_T[$l2])($l8, $l6);
$l0 = $t37;
$t38 = $l0;
if ($t38) { break 3; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t39 = (($l5 & 65535) >= $l7);
if ($t39) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = (unpack('V', $__astroPHP_M, $t41)[1]) + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
global $__astroPHP_T;
$t43 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t42)[1]])(unpack('V', $__astroPHP_M, $t40)[1], $l1, $l2);
$l0 = $t43;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2980($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
global $__astroPHP_T;
$t3 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t2)[1]])(unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2981($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f2958($l3, unpack('V', $__astroPHP_M, $t3)[1], $l1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(0, $l3, $l1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

