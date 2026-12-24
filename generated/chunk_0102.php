<?php
namespace AstroPHP\Internal\Generated;
function f2879($l0, $l1) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = ($l0 != (0.0));
if ($t0) { break 1; }
$t1 = $l1; $t2 = 48; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$l3 = ($l1 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$l11 = unpack('q', pack('e', $l0))[1];
$t3 = ($l11 >= 0);
if ($t3) { break 1; }
$t4 = $l1; $t5 = 45; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
$l12 = ($l11 << (1 & 63)) & 9007199254740990;
do {
do {
do {
$l4 = (((__shru64($l11, 52)) & 0xFFFFFFFF)) & 2047;
$t6 = $l4;
if ($t6) { break 1; }
$l3 = 4294966222;
break 2;
} while (false);
$l3 = ($l4 + 4294966221) & 0xFFFFFFFF;
do {
$t7 = ($l12 === 0);
if ($t7) { break 1; }
$l12 = $l12 | 9007199254740992;
break 2;
} while (false);
$l5 = (__s32((((__mul32($l3, 631305)) + 4294705633) & 0xFFFFFFFF)) >> (21 & 31)) & 0xFFFFFFFF;
$t8 = ((1131912 - (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l12 = unpack('P', $__astroPHP_M, $t8)[1];
$l3 = (((__s32((__mul32($l5, 4293225649))) >> (19 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l13 = ((11 - $l3) & 0xFFFFFFFF);
f3028(($l2 + 64) & 0xFFFFFFFF, __shru64((__add64((__shru64($l12, 53)), $l12)), $l13), 0, 1844674407370955162, 0);
do {
$t9 = $l2 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
$l13 = __add64((__shru64((__sub64($l12, (__shru64($l12, 54)))), $l13)), (((int)(((($l4 + 4294966213) & 0xFFFFFFFF) < 4294967290)))));
$t10 = __ltu64((__mul64($l11, 10)), $l13);
if ($t10) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l11 = __shru64($l12, (((10 - $l3) & 0xFFFFFFFF)));
$l11 = __sub64($l11, (__shru64($l11, 1)));
$l12 = ((int)(__ltu64($l11, $l13)));
$l11 = __add64(((($l4 === 998)) ? (((($l11 & 0xFFFFFFFF)) & 1) ? -1 : $l12) : $l12), $l11);
break 2;
} while (false);
$l5 = (__s32((__mul32($l3, 315653))) >> (20 & 31)) & 0xFFFFFFFF;
$l4 = (2 - $l5) & 0xFFFFFFFF;
$l6 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t11 = (($l6 + 1131912) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l13 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 88; $t13 = $l13; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = (($l6 + 1131904) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l14 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 80; $t16 = $l14; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$l4 = (((__s32((__mul32($l4, 1741647))) >> (19 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l15 = ($l12 | 1) << ($l4 & 63);
f3028(($l2 + 48) & 0xFFFFFFFF, $l13, 0, $l15, 0);
f3028(($l2 + 32) & 0xFFFFFFFF, $l14, 0, $l15, 0);
$t17 = $l2 + 56; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 40; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l14 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 48; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l16 = __add64($l14, (unpack('P', $__astroPHP_M, $t19)[1]));
$l14 = __add64((unpack('P', $__astroPHP_M, $t17)[1]), (((int)(__ltu64($l16, $l14)))));
f3028(($l2 + 16) & 0xFFFFFFFF, $l14, 0, 4722366482869645214, 0);
$l15 = $l11 & 1;
do {
do {
do {
do {
$l6 = ((__shru64($l13, ((($l4 & 63) ^ 63)))) & 0xFFFFFFFF);
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l11 = __shru64((unpack('P', $__astroPHP_M, $t20)[1]), 8);
$l3 = ((__add64((__mul64($l11, 4294966296)), $l14)) & 0xFFFFFFFF);
$t21 = ($l6 > $l3);
if ($t21) { break 1; }
$t22 = ($l6 < $l3);
if ($t22) { break 4; }
f2877(($l2 + 8) & 0xFFFFFFFF, __add64($l12, -1), ($l2 + 80) & 0xFFFFFFFF, $l4);
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ord($__astroPHP_M[$t23]);
if ($t24) { break 2; }
$t25 = $l2 + 9; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((int)(($l15 === 0))) & (ord($__astroPHP_M[$t25]));
if ($t26) { break 2; }
break 4;
} while (false);
$t27 = (((((($l15 & 0xFFFFFFFF)) ^ 1) | ((int)(($l16 !== 0)))) | $l3) === 0);
if ($t27) { break 2; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l11 = __add64($l11, -1);
$l3 = 1000;
} while (false);
$l6 = ($l3 - ($l6 >> (1 & 31))) & 0xFFFFFFFF;
$l3 = ((__mul32($l6, 656)) + 32800) & 0xFFFFFFFF;
$l7 = $l3 >> (16 & 31);
$l11 = __add64((__mul64($l11, 10)), $l7);
$t28 = (($l3 & 65520) >= 656);
if ($t28) { break 1; }
f2877($l2, $l12, ($l2 + 80) & 0xFFFFFFFF, $l4);
do {
$t29 = $l2; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) !== ($l6 & 1));
if ($t30) { break 1; }
$t31 = $l2 + 1; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l11 = __sub64($l11, ((((ord($__astroPHP_M[$t31])) & $l7)) & 1));
break 2;
} while (false);
$l11 = __add64($l11, -1);
} while (false);
$t32 = $l2 + 88; $t33 = 0; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l2 + 80; $t35 = 0; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l2 + 96; $t37 = 0; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$l12 = (__shru64((__mul64($l11, 28999941890838049)), 8)) | (__mul64($l11, 2377900603251621888));
$l3 = (int)(__ltu64($l12, 184467440738));
$l8 = ($l3) ? 4 : 0;
$l11 = ($l3) ? $l12 : $l11;
$l12 = ($l11 << (60 & 63)) | (__shru64((__mul64($l11, 182622766329724561)), 4));
$l3 = (int)(__ltu64($l12, 1844674407370956));
$l9 = ($l3) ? 2 : 0;
$l11 = ($l3) ? $l12 : $l11;
$l12 = ($l11 << (62 & 63)) | (__shru64((__mul64($l11, -8116567392432202711)), 2));
$l7 = (int)(__ltu64($l12, 184467440737095517));
$l11 = ($l7) ? $l12 : $l11;
$l12 = ($l11 << (63 & 63)) | (__shru64((__mul64($l11, -3689348814741910323)), 1));
$l10 = (int)(__ltu64($l12, 1844674407370955162));
$l6 = ((((((($l8 | $l9) | $l7) << (1 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
do {
do {
$l11 = ($l10) ? $l12 : $l11;
$t38 = __ltu64(99999999, $l11);
if ($t38) { break 1; }
$t39 = f2878(($l11 & 0xFFFFFFFF), ($l2 + 80) & 0xFFFFFFFF);
$l4 = $t39 & 255;
break 2;
} while (false);
$l12 = __divu64($l11, 100000000);
$t40 = f2878(($l12 & 0xFFFFFFFF), ($l2 + 80) & 0xFFFFFFFF);
$l4 = $t40 & 255;
$l3 = ((($l2 + 80) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$l11 = __add64((__shru64((__mul64((__sub64($l11, (__mul64($l12, 100000000)))), 281474978)), 16)), 1);
$t41 = ((((__shru64($l11, 31)) & 0xFFFFFFFF)) & 510) + 1126820; if ($t41 < 0 || $t41 + 2 > $__astroPHP_N) __oob($t41);
$t42 = $l3; $t43 = (ord($__astroPHP_M[$t41]) | (ord($__astroPHP_M[$t41 + 1]) << 8)); if ($t42 < 0 || $t42 + 2 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255);
$l11 = __mul64(($l11 & 4294967295), 100);
$t44 = ((((__shru64($l11, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t44 < 0 || $t44 + 2 > $__astroPHP_N) __oob($t44);
$t45 = $l3 + 2; $t46 = (ord($__astroPHP_M[$t44]) | (ord($__astroPHP_M[$t44 + 1]) << 8)); if ($t45 < 0 || $t45 + 2 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255);
$l11 = __mul64(($l11 & 4294967292), 100);
$t47 = ((((__shru64($l11, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t47 < 0 || $t47 + 2 > $__astroPHP_N) __oob($t47);
$t48 = $l3 + 4; $t49 = (ord($__astroPHP_M[$t47]) | (ord($__astroPHP_M[$t47 + 1]) << 8)); if ($t48 < 0 || $t48 + 2 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255);
$t50 = ((((__shru64((__mul64(($l11 & 4294967280), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t50 < 0 || $t50 + 2 > $__astroPHP_N) __oob($t50);
$t51 = $l3 + 6; $t52 = (ord($__astroPHP_M[$t50]) | (ord($__astroPHP_M[$t50 + 1]) << 8)); if ($t51 < 0 || $t51 + 2 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
} while (false);
$l3 = ($l6 + $l4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t53 = (__s32($l6) < __s32(0));
if ($t53) { break 1; }
$t54 = (__s32($l3) < __s32(22));
if ($t54) { break 2; }
} while (false);
$l5 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t55 = ($l5 < 21);
if ($t55) { break 2; }
$t56 = ((($l3 + 5) & 0xFFFFFFFF) < 6);
if ($t56) { break 4; }
$t57 = $l2 + 80; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = $l1; $t59 = ord($__astroPHP_M[$t57]); if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = ($l4 !== 1);
if ($t60) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$t61 = ($l4 === 0);
if ($t61) { break 1; }
__copy($__astroPHP_M, $l1, ($l2 + 80) & 0xFFFFFFFF, $l4);
} while (false);
$l3 = ($l1 + $l4) & 0xFFFFFFFF;
$l1 = ((($l5 + (((((($l8 + $l9) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t62 = ($l1 === 0);
if ($t62) { break 6; }
$t63 = $l3; $t64 = 48; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t65 = ($l3 === 0);
if ($t65) { break 1; }
__copy($__astroPHP_M, $l1, ($l2 + 80) & 0xFFFFFFFF, $l3);
} while (false);
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$t66 = $l1; $t67 = 46; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
do {
$l4 = (0 - $l6) & 0xFFFFFFFF;
$t68 = ($l4 === 0);
if ($t68) { break 1; }
__copy($__astroPHP_M, $l1, ((($l2 + 80) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, $l4);
} while (false);
$l3 = ($l1 - $l6) & 0xFFFFFFFF;
break 4;
} while (false);
$t69 = $l1 + 1; $t70 = 46; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
do {
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t71 = ($l4 === 0);
if ($t71) { break 1; }
__copy($__astroPHP_M, $l1, (($l2 + 80) & 0xFFFFFFFF) | 1, $l4);
} while (false);
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$t72 = $l1; $t73 = 11824; if ($t72 < 0 || $t72 + 2 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t74 = ($l3 === 0);
if ($t74) { break 2; }
$t75 = $l1; $t76 = 48; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t77 = ($l4 === 0);
if ($t77) { break 1; }
__copy($__astroPHP_M, $l1, ($l2 + 80) & 0xFFFFFFFF, $l4);
} while (false);
$l3 = ($l1 + $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$t78 = $l1; $t79 = 101; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$t80 = $l1 + 1; $t81 = ((__s32($l3) > __s32(0))) ? 43 : 45; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$l4 = ($l1 + 2) & 0xFFFFFFFF;
do {
do {
$l3 = (__s32($l5) >> (31 & 31)) & 0xFFFFFFFF;
$l3 = (($l5 ^ $l3) - $l3) & 0xFFFFFFFF;
$t82 = ($l3 > 99);
if ($t82) { break 1; }
do {
$t83 = ($l3 > 9);
if ($t83) { break 1; }
$t84 = $l4; $t85 = $l3 | 48; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255);
$l3 = 1;
break 3;
} while (false);
$t86 = (($l3 << (1 & 31)) & 0xFFFFFFFF) + 1126820; if ($t86 < 0 || $t86 + 2 > $__astroPHP_N) __oob($t86);
$t87 = $l4; $t88 = (ord($__astroPHP_M[$t86]) | (ord($__astroPHP_M[$t86 + 1]) << 8)); if ($t87 < 0 || $t87 + 2 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255);
$l3 = 2;
break 2;
} while (false);
$l5 = __mul32($l3, 6554);
$t89 = $l1 + 4; $t90 = ((((__mul32(($l5 >> (16 & 31)), 246)) + $l3) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = (((($l5 >> (15 & 31)) & 510) + 1126820) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 2 > $__astroPHP_N) __oob($t91);
$t92 = $l1 + 2; $t93 = (ord($__astroPHP_M[$t91]) | (ord($__astroPHP_M[$t91 + 1]) << 8)); if ($t92 < 0 || $t92 + 2 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255);
$l3 = 3;
} while (false);
$l3 = ($l4 + $l3) & 0xFFFFFFFF;
} while (false);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2880($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__astroPHP_M, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2881($l0, $l2, $l1, 1, 1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2881($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f2882(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
$t0 = $l5 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f2937($l4, unpack('V', $__astroPHP_M, $t2)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2882($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = 0;
do {
do {
$t0 = $l5;
if ($t0) { break 1; }
break 2;
} while (false);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l3);
if ($t1) { break 1; }
$l7 = (($l5 === 1)) ? 8 : ((($l5 < 1025)) ? 4 : 1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = ((unpack('V', $__astroPHP_M, $t2)[1]) << (1 & 31)) & 0xFFFFFFFF;
$l8 = (($l8 > $l2)) ? $l8 : $l2;
$l7 = (($l7 > $l8)) ? $l7 : $l8;
f2883(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
do {
$t3 = $l6 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l6 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = $l6 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l7 = 4294967295;
} while (false);
$t12 = $l0 + 4; $t13 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2883($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l6 = 1;
$l7 = 4;
do {
do {
$l10 = __mul64($l4, $l2);
$t0 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l10 & 0xFFFFFFFF);
$t1 = ($l2 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l7 = 0;
$l8 = ($l5 + 28) & 0xFFFFFFFF;
do {
do {
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l9 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l9 === 0);
if ($t4) { break 1; }
$t5 = $l5 + 28; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = __mul32($l9, $l4);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$l8 = ($l5 + 24) & 0xFFFFFFFF;
break 2;
} while (false);
} while (false);
$t8 = $l8; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
do {
do {
$t10 = $l5 + 28; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 1; }
do {
$t12 = $l5 + 24; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l7;
if ($t13) { break 1; }
f2648(($l5 + 16) & 0xFFFFFFFF, $l3, $l2);
$t14 = $l5 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l5 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
break 3;
} while (false);
$t16 = f140($l4, $l7, $l3, $l2);
$l4 = $t16;
$l1 = $l2;
break 2;
} while (false);
f2648(($l5 + 8) & 0xFFFFFFFF, $l3, $l2);
$t17 = $l5 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l5 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
} while (false);
do {
$t19 = $l4;
if ($t19) { break 1; }
$t20 = $l0 + 4; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l7 = 8;
break 3;
} while (false);
$t22 = $l0 + 4; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l6 = 0;
$l7 = 8;
$l2 = $l1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$t24 = (($l0 + $l7) & 0xFFFFFFFF); $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2884($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
f2942($l0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (($l2 + (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF); $t3 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l0 + 8; $t5 = ($l2 + 1) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2885($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 4; $t1 = ($l2 - $l3) & 0xFFFFFFFF; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = ($l1 + $l3) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2886($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 15; $t4 = ord($__astroPHP_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f2990($l1, 52, ($l2 + 15) & 0xFFFFFFFF, 1137336, 1137544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = unpack('V', $__astroPHP_M, $t5)[1];
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2887($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 15; $t4 = ord($__astroPHP_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f2990($l1, 52, ($l2 + 15) & 0xFFFFFFFF, 1137336, 1137560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l3 = unpack('P', $__astroPHP_M, $t5)[1];
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2888($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l0 = ord($__astroPHP_M[$t1]);
$t2 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1137584; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 1137576; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = f2980($l1, unpack('V', $__astroPHP_M, $t2)[1], ord($__astroPHP_M[$t3]));
return $t4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2889($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2976($l1, 1137368, 15, ($l2 + 12) & 0xFFFFFFFF, 1137352);
$l0 = $t2;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2890($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 10;
$l4 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l2 + 12; $t3 = 999; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
$t4 = f2886(($l2 + 8) & 0xFFFFFFFF, 1137440);
$t5 = ($l4 > $t4);
if ($t5) { break 1; }
do {
do {
$t6 = ($l4 > 9);
if ($t6) { break 1; }
$l5 = $l4;
break 2;
} while (false);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l5 = (__mul32($l4, 5243)) >> (19 & 31);
$t7 = (((((__mul32($l5, 2147483548)) + $l4) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1137136; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$t8 = (($l3 + $l1) & 0xFFFFFFFF); $t9 = (ord($__astroPHP_M[$t7]) | (ord($__astroPHP_M[$t7 + 1]) << 8)); if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255);
} while (false);
do {
do {
$t10 = ($l0 === 0);
if ($t10) { break 1; }
$t11 = ($l5 === 0);
if ($t11) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t12 = (($l1 + $l3) & 0xFFFFFFFF); $t13 = ($l5 & 15) | 48; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
$t14 = $l2 + 8; $t15 = 0; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l2 + 12; $t17 = 10000; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
$t18 = f2886(($l2 + 8) & 0xFFFFFFFF, 1137492);
$l5 = $t18;
$t19 = ($l5 === 0);
if ($t19) { break 1; }
$l6 = ($l1 + $l3) & 0xFFFFFFFF;
$l7 = __divu($l4, $l5);
$l4 = ($l4 - (__mul32($l7, $l5))) & 0xFFFFFFFF;
$l5 = (__mul32($l4, 5243)) >> (19 & 31);
$t20 = (($l5 << (1 & 31)) & 0xFFFFFFFF) + 1137136; if ($t20 < 0 || $t20 + 2 > $__astroPHP_N) __oob($t20);
$t21 = (($l6 + 4294967292) & 0xFFFFFFFF); $t22 = (ord($__astroPHP_M[$t20]) | (ord($__astroPHP_M[$t20 + 1]) << 8)); if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = (((((__mul32($l5, 2147483548)) + $l4) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1137136; if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$t24 = (($l6 + 4294967294) & 0xFFFFFFFF); $t25 = (ord($__astroPHP_M[$t23]) | (ord($__astroPHP_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l4 = $l7;
continue 2;
} while (false);
break;
}
f2996(1137544);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2891($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 20;
$l7 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l2; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; $t3 = 999; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
do {
$t4 = f2887($l2, 1137440);
$t5 = __ltu64($t4, $l7);
if ($t5) { break 1; }
do {
$t6 = !__ltu64(9, $l7);
if ($t6) { break 1; }
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l4 = ($l7 & 0xFFFFFFFF);
$l5 = (__mul32($l4, 5243)) >> (19 & 31);
$t7 = (((((__mul32($l5, 2147483548)) + $l4) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1137136; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$t8 = (($l3 + $l1) & 0xFFFFFFFF); $t9 = (ord($__astroPHP_M[$t7]) | (ord($__astroPHP_M[$t7 + 1]) << 8)); if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$l7 = $l5;
} while (false);
do {
do {
$t10 = ($l0 === 0);
if ($t10) { break 1; }
$t11 = ($l7 === 0);
if ($t11) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t12 = (($l1 + $l3) & 0xFFFFFFFF); $t13 = ((($l7 & 0xFFFFFFFF)) & 15) | 48; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
$t14 = $l2; $t15 = 0; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l2 + 8; $t17 = 10000; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
do {
$t18 = f2887($l2, 1137492);
$l8 = $t18;
$t19 = ($l8 === 0);
if ($t19) { break 1; }
$l4 = ($l1 + $l3) & 0xFFFFFFFF;
$l9 = __divu64($l7, $l8);
$l5 = ((__sub64($l7, (__mul64($l9, $l8)))) & 0xFFFFFFFF);
$l6 = (__mul32($l5, 5243)) >> (19 & 31);
$t20 = (($l6 << (1 & 31)) & 0xFFFFFFFF) + 1137136; if ($t20 < 0 || $t20 + 2 > $__astroPHP_N) __oob($t20);
$t21 = (($l4 + 4294967292) & 0xFFFFFFFF); $t22 = (ord($__astroPHP_M[$t20]) | (ord($__astroPHP_M[$t20 + 1]) << 8)); if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = (((((__mul32($l6, 2147483548)) + $l5) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1137136; if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$t24 = (($l4 + 4294967294) & 0xFFFFFFFF); $t25 = (ord($__astroPHP_M[$t23]) | (ord($__astroPHP_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l7 = $l9;
continue 2;
} while (false);
break;
}
f2996(1137560);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2892($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2893($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2894($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2895($l0);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2895($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = 0 + 1160352; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
global $__astroPHP_T;
($__astroPHP_T[($l0) ? $l0 : 137])(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2896($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2897($l0);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2897($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = (($l3 & 1) === 0);
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 4; $t5 = $l3 >> (1 & 31); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 9; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
f2900($l1, 1137632, unpack('V', $__astroPHP_M, $t8)[1], ord($__astroPHP_M[$t10]), ord($__astroPHP_M[$t11]));
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1; $t13 = 4294967295; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 12; $t15 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l0 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 9; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
f2900($l1, 1137660, unpack('V', $__astroPHP_M, $t16)[1], ord($__astroPHP_M[$t18]), ord($__astroPHP_M[$t19]));
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2898($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
f2937(0, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = (($l4 === 1)) ? 8 : 4;
$t3 = $l2;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$l2 = (($l6 > $l2)) ? $l6 : $l2;
f2899(($l5 + 4) & 0xFFFFFFFF, $t3, unpack('V', $__astroPHP_M, $t2)[1], $l2, $l3, $l4);
do {
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l5 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f2937(unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2899($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = 1;
$l7 = 4;
do {
do {
$l8 = __mul64($l5, $l3);
$t0 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) === 0);
if ($t0) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$l3 = ($l8 & 0xFFFFFFFF);
$t1 = ($l3 <= ((2147483648 - $l4) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = f140($l2, __mul32($l5, $l1), $l4, $l3);
$l7 = $t3;
break 2;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$l7 = $l4;
break 3;
} while (false);
f142();
$t5 = f138($l3, $l4);
$l7 = $t5;
} while (false);
$t6 = $l7;
if ($t6) { break 1; }
$t7 = $l0 + 4; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = $l0 + 4; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l6 = 0;
} while (false);
$l7 = 8;
} while (false);
$t11 = (($l0 + $l7) & 0xFFFFFFFF); $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2900($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = f2917(1);
$t1 = $t0 & 255;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 1; } else { break 2; }
} while (false);
$t2 = 0 + 1160356; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (__s32($l6) <= __s32(4294967295));
if ($t3) { break 4; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t4 = (__s32($l7) < __s32($l6));
if ($t4) { break 5; }
$t5 = 0 + 1160356; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = 0 + 1160360; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 2; }
$t9 = 0 + 1160356; $t10 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 3;
} while (false);
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
global $__astroPHP_T;
($__astroPHP_T[unpack('V', $__astroPHP_M, $t11)[1]])($l5, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
global $__astroPHP_T;
($__astroPHP_T[unpack('V', $__astroPHP_M, $t12)[1]])(($l5 + 8) & 0xFFFFFFFF, $l0);
$t13 = $l5 + 29; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l5 + 28; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l5 + 24; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l5 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = 0 + 1160360; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = 0 + 1160364; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (unpack('V', $__astroPHP_M, $t23)[1]) + 20; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
global $__astroPHP_T;
($__astroPHP_T[unpack('V', $__astroPHP_M, $t24)[1]])(unpack('V', $__astroPHP_M, $t22)[1], ($l5 + 16) & 0xFFFFFFFF);
$t25 = 0 + 1160356; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = 0 + 1160356; $t27 = ($l5 + 4294967295) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = (__s32($l5) <= __s32(0));
if ($t28) { break 4; }
} while (false);
$t29 = 0 + 1160348; $t30 = 0; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l3;
if ($t31) { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1137864, 28, 1137892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1137940, 77, 1137980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2902($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2901($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = 0 + 1160372; $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2902($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2930($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2903($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = ($l1 < 9);
if ($t0) { break 1; }
$t1 = f2904($l1, $l0);
$s0 = $t1;
return $s0;
} while (false);
$t2 = f2905($l0);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2904($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = 0 + 1160332; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((((4294967248 - (unpack('V', $__astroPHP_M, $t0)[1])) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$l0 = (($l0 > 16)) ? $l0 : 16;
$t1 = ($l1 >= ((((($l3 < 4294967232)) ? $l3 : 4294967232) - $l0) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l3 = (($l1 < 11)) ? 16 : ((($l1 + 11) & 0xFFFFFFFF) & 4294967288);
$t2 = f2905(((($l0 + $l3) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$l2 = ($l1 + 4294967288) & 0xFFFFFFFF;
do {
do {
$l4 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t4 = $l4 & $l1;
if ($t4) { break 1; }
$l0 = $l2;
break 2;
} while (false);
$l5 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$l1 = (((($l4 + $l1) & 0xFFFFFFFF) & ((0 - $l0) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l1 + ((((($l1 - $l2) & 0xFFFFFFFF) > 16)) ? 0 : $l0)) & 0xFFFFFFFF;
$l1 = ($l0 - $l2) & 0xFFFFFFFF;
$l4 = (($l6 & 4294967288) - $l1) & 0xFFFFFFFF;
do {
$t6 = (($l6 & 3) === 0);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 4; $t9 = ($l4 | ((unpack('V', $__astroPHP_M, $t7)[1]) & 1)) | 2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l4 = ($l0 + $l4) & 0xFFFFFFFF;
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 4; $t12 = (unpack('V', $__astroPHP_M, $t10)[1]) | 1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l5; $t15 = ($l1 | ((unpack('V', $__astroPHP_M, $t13)[1]) & 1)) | 2; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l4 = ($l2 + $l1) & 0xFFFFFFFF;
$t16 = $l4 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l4 + 4; $t18 = (unpack('V', $__astroPHP_M, $t16)[1]) | 1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
f2911($l2, $l1);
break 2;
} while (false);
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l2 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0 + 4; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = ($l2 + $l1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
do {
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = (($l1 & 3) === 0);
if ($t25) { break 1; }
$l2 = $l1 & 4294967288;
$t26 = ($l2 <= (($l3 + 16) & 0xFFFFFFFF));
if ($t26) { break 1; }
$t27 = $l0 + 4; $t28 = ($l3 | ($l1 & 1)) | 2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l1 = ($l0 + $l3) & 0xFFFFFFFF;
$l3 = ($l2 - $l3) & 0xFFFFFFFF;
$t29 = $l1 + 4; $t30 = $l3 | 3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l2 = ($l0 + $l2) & 0xFFFFFFFF;
$t31 = $l2 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 4; $t33 = (unpack('V', $__astroPHP_M, $t31)[1]) | 1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
f2911($l1, $l3);
} while (false);
$l2 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

