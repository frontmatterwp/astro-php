<?php
namespace AstroPHP\Internal\Generated;
final class C858 {
public static function f858($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C464::f464($l2, $l1);
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 296; $t3 = unpack('P', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 288; $t5 = $l11; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
C720::f720($l2, $l1);
$t6 = $l1 + 553; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 553; $t8 = (ord($__astroPHP_M[$t6])) | 128; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
C750::f750(($l2 + 40) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 64; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 32; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l2 + 56; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 24; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
do {
$t15 = $l1 + 540; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = C1748::f1748(unpack('V', $__astroPHP_M, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l1 + 536; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
$t20 = $l1 + 232; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 0);
if ($t21) { break 1; }
C859::f859($l1, ($l2 + 24) & 0xFFFFFFFF);
} while (false);
$t22 = $l1 + 184; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = unpack('V', $__astroPHP_M, $t22)[1];
$l4 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$t23 = $l1 + 180; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 308; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l7 = unpack('V', $__astroPHP_M, $t25)[1];
$l8 = 4;
do {
do {
$t26 = ($l3 === 0);
if ($t26) { break 1; }
do {
do {
$t27 = $l6 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l9 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l9 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l10 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l4 <= $l10);
if ($t29) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l10 = (($l10 - $l4) & 0xFFFFFFFF) & 4294967292;
$t30 = $l9; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l10 < (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l9 + 16; $t33 = $l10; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l8 = $l10;
} while (false);
$l9 = $l8;
$l8 = $l9;
do {
$t34 = $l9;
if ($t34) { break 1; }
$t35 = C1786::f1786($l6, 4, $l4);
$l8 = $t35;
} while (false);
$l9 = $l8;
$l8 = $l9;
$t36 = ($l9 === 0);
if ($t36) { break 2; }
} while (false);
$t37 = $l2 + 84; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 80; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 76; $t42 = 0; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 72; $t44 = $l8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l9 = ($l5 + $l4) & 0xFFFFFFFF;
$t45 = $l2 + 92; $t46 = $l9; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 88; $t48 = $l5; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
do {
do {
$l3 = $l5;
$t49 = ($l3 !== $l9);
if ($t49) { break 1; }
$l5 = $l3;
$l3 = 0;
break 2;
} while (false);
$l5 = ($l3 + 16) & 0xFFFFFFFF;
$t50 = $l2 + 88; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l5 = $l5;
$l3 = $l3;
} while (false);
$l6 = $l5;
do {
do {
$l3 = $l3;
$t52 = $l3;
if ($t52) { break 1; }
$l5 = $l4;
$l3 = 2;
break 2;
} while (false);
$t53 = $l3 + 5; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 101; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l3; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l2 + 96; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l3 + 14; if ($t59 < 0 || $t59 + 2 > $__astroPHP_N) __oob($t59);
$l5 = (ord($__astroPHP_M[$t59]) | (ord($__astroPHP_M[$t59 + 1]) << 8));
$t60 = $l3 + 13; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$l3 = ord($__astroPHP_M[$t60]);
} while (false);
$l5 = $l5;
do {
$l8 = $l3;
$t61 = (($l8 & 255) === 2);
if ($t61) { break 1; }
do {
$t62 = $l2 + 76; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l4 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l2 + 80; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l4 !== (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
C281::f281(($l2 + 72) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
} while (false);
$t65 = $l2 + 72; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l3 = ((unpack('V', $__astroPHP_M, $t65)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t66 = $l2 + 96; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l3; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l2 + 101; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l3 + 5; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l3 + 14; $t73 = $l5; if ($t72 < 0 || $t72 + 2 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255);
$t74 = $l3 + 13; $t75 = $l8; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l2 + 76; $t77 = ($l4 + 1) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l3 = $l5;
$l5 = $l6;
continue 2;
} while (false);
break;
}
$t78 = $l2 + 24; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l0 + 68; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l2 + 32; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 76; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l0 + 4; $t85 = $l7; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0; $t87 = 0; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 72; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l0 + 16; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l2 + 80; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l0 + 24; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$t94 = $l2; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
$t95 = $l0 + 32; $t96 = unpack('P', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l2 + 8; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l0 + 40; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l2 + 16; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l0 + 48; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l1 + 304; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l0 + 8; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l1 + 540; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l3 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l0 + 84; $t108 = 4294967295; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l0 + 92; $t110 = $l3; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 48; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$t112 = $l0 + 60; $t113 = unpack('P', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
$t114 = $l2 + 40; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$t115 = $l0 + 52; $t116 = unpack('P', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
