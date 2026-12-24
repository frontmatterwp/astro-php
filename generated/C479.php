<?php
namespace AstroPHP\Internal\Generated;
final class C479 {
public static function f479($l0, $l1) {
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
$t0 = $l1 + 68; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 48; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = ($l2 - $l3) & 0xFFFFFFFF;
$l10 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (32 & 63)) | $l4;
$t3 = $l1 + 64; $t4 = $l10; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 72; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l11 = unpack('P', $__astroPHP_M, $t5)[1];
$l5 = $l2;
do {
do {
do {
$t6 = $l1 + 60; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l6 < $l2);
if ($t7) { break 1; }
$l7 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l7;
$l9 = ($l8 + 32) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l5;
$l5 = ($l8 + $l7) & 0xFFFFFFFF;
$t8 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (ord($__astroPHP_M[$t8])) + 1099904; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10) { break 2; }
$t11 = (($l5 + 1) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (ord($__astroPHP_M[$t11])) + 1099904; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13) { break 5; }
$t14 = (($l5 + 2) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (ord($__astroPHP_M[$t14])) + 1099904; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ord($__astroPHP_M[$t15]);
if ($t16) { break 4; }
$t17 = (($l5 + 3) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (ord($__astroPHP_M[$t17])) + 1099904; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ord($__astroPHP_M[$t18]);
if ($t19) { break 3; }
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l5 = $l7;
$t20 = ($l7 === 32);
if ($t20) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l8;
$l7 = $l7;
break 7;
} while (false);
$l5 = $l8;
$l7 = ($l7 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l5 = $l8;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l5 = $l8;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = $l9;
$l7 = $l9;
$t21 = ($l6 >= $l9);
if ($t21) { continue 1; }
break;
}
} while (false);
do {
$l5 = $l5;
$t22 = $l1 + 52; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l5 === $l6);
if ($t23) { break 1; }
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$t24 = (($l5 + $l7) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = (ord($__astroPHP_M[$t24])) + 1099904; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 2; }
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l8;
$t27 = ((($l5 + $l8) & 0xFFFFFFFF) === $l6);
if ($t27) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l5;
$l7 = $l7;
break 2;
} while (false);
$t28 = $l1 + 56; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 208; $t31 = 4; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$l11 = ($l11 & -256) | 4;
$t32 = $l1 + 72; $t33 = $l11; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l0 + 8; $t35 = $l11; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$l10 = (((($l6 - $l3) & 0xFFFFFFFF)) << (32 & 63)) | ($l10 & 4294967295);
$t36 = $l1 + 64; $t37 = $l10; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l0; $t39 = $l10; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l1 + 200; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l5 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 184; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l5 >= $l6);
if ($t42) { break 2; }
$l5 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$l7 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l5) & 0xFFFFFFFF;
$t43 = $l1 + 180; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l5 = ((($l5 + (unpack('V', $__astroPHP_M, $t43)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t44 = $l5; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = (($l5 + 5) & 0xFFFFFFFF); $t47 = 0; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$l8 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l7 = $l8;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t48 = $l8;
if ($t48) { continue 1; }
break;
}
$t49 = $l1 + 200; $t50 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 2;
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t51 = $l1 + 56; $t52 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
do {
$t53 = ($l5 !== $l2);
if ($t53) { break 1; }
do {
do {
$t54 = $l1 + 52; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l5 === (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l5; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = (__s32((__s8_32(ord($__astroPHP_M[$t56])))) > __s32(4294967295));
if ($t57) { break 2; }
$t58 = C297::f297(($l1 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t59 = $l1 + 56; $t60 = ($l5 + 1) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
$t61 = $l1 + 208; $t62 = 4; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$t63 = $l1 + 72; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$l10 = ((unpack('P', $__astroPHP_M, $t63)[1]) & -256) | 4;
$t64 = $l1 + 72; $t65 = $l10; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l0 + 8; $t67 = $l10; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l1 + 56; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l1 + 48; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 64; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$l11 = unpack('P', $__astroPHP_M, $t70)[1];
$l10 = (((((unpack('V', $__astroPHP_M, $t68)[1]) - (unpack('V', $__astroPHP_M, $t69)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l11 & 4294967295);
$t71 = $l1 + 64; $t72 = $l10; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l0; $t74 = $l10; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l1 + 200; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l1 + 184; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l6 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = ($l5 >= $l6);
if ($t77) { break 1; }
$l4 = ($l11 & 0xFFFFFFFF);
$l5 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$l7 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l5) & 0xFFFFFFFF;
$t78 = $l1 + 180; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l5 = ((($l5 + (unpack('V', $__astroPHP_M, $t78)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t79 = $l5; $t80 = $l4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = (($l5 + 5) & 0xFFFFFFFF); $t82 = 0; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$l8 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l7 = $l8;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t83 = $l8;
if ($t83) { continue 1; }
break;
}
$t84 = $l1 + 200; $t85 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
} while (false);
$t86 = $l1 + 72; $t87 = 0; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l1 + 64; $t89 = 0; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l1 + 204; $t91 = 0; if ($t90 < 0 || $t90 + 2 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
